<?php
require_once 'config.php';
setJsonHeaders();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$userId = checkAuth();
$pdo    = getDB();

switch ($action) {

    case 'create':
        $data = [
            'client_nom'          => trim($_POST['client_nom'] ?? ''),
            'client_prenom'       => trim($_POST['client_prenom'] ?? ''),
            'client_telephone'    => trim($_POST['client_telephone'] ?? ''),
            'imei'                => trim($_POST['imei'] ?? ''),
            'marque'              => trim($_POST['marque'] ?? ''),
            'modele'              => trim($_POST['modele'] ?? ''),
            'couleur'             => trim($_POST['couleur'] ?? ''),
            'prix_unitaire'       => floatval($_POST['prix_unitaire'] ?? 0),
            'quantite'            => intval($_POST['quantite'] ?? 1),
            'garantie_duree'      => trim($_POST['garantie_duree'] ?? ''),
            'garantie_conditions' => trim($_POST['garantie_conditions'] ?? ''),
            'signature_vendeur'   => $_POST['signature_vendeur'] ?? null,
            'signature_client'    => $_POST['signature_client']  ?? null,
            'notes'               => trim($_POST['notes'] ?? ''),
        ];

        $required = ['client_nom','client_prenom','client_telephone','imei','marque','modele','prix_unitaire'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                echo json_encode(['success' => false, 'message' => "Champ requis: $field"]);
                exit;
            }
        }

        $data['montant_total']  = $data['prix_unitaire'] * $data['quantite'];
        $data['numero_facture'] = genererNumeroFacture($pdo, $userId);
        $data['utilisateur_id'] = $userId;

        $stmt = $pdo->prepare("
            INSERT INTO factures 
            (numero_facture, utilisateur_id, client_nom, client_prenom, client_telephone,
             imei, marque, modele, couleur, prix_unitaire, quantite, montant_total,
             garantie_duree, garantie_conditions, signature_vendeur, signature_client, notes)
            VALUES 
            (:numero_facture, :utilisateur_id, :client_nom, :client_prenom, :client_telephone,
             :imei, :marque, :modele, :couleur, :prix_unitaire, :quantite, :montant_total,
             :garantie_duree, :garantie_conditions, :signature_vendeur, :signature_client, :notes)
        ");
        $stmt->execute($data);
        $factureId = $pdo->lastInsertId();

        $stmt2 = $pdo->prepare("SELECT f.*, u.nom_boutique, u.nom_proprietaire, u.prenom_proprietaire, u.telephone as boutique_tel, u.adresse as boutique_adresse, u.email as boutique_email FROM factures f JOIN utilisateurs u ON f.utilisateur_id = u.id WHERE f.id = ?");
        $stmt2->execute([$factureId]);
        $facture = $stmt2->fetch();
        echo json_encode(['success' => true, 'message' => 'Facture créée avec succès', 'facture' => $facture]);
        break;

    case 'list':
        $search = trim($_GET['search'] ?? '');
        $page   = max(1, intval($_GET['page'] ?? 1));
        $limit  = 20;
        $offset = ($page - 1) * $limit;

        $where  = "WHERE f.utilisateur_id = ?";
        $params = [$userId];

        if ($search) {
            $where .= " AND (f.numero_facture LIKE ? OR f.client_telephone LIKE ? OR f.client_nom LIKE ? OR f.client_prenom LIKE ? OR f.imei LIKE ?)";
            $s = "%$search%";
            $params = array_merge($params, [$s,$s,$s,$s,$s]);
        }

        $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM factures f $where");
        $stmtCount->execute($params);
        $total = $stmtCount->fetchColumn();

        $stmt = $pdo->prepare("SELECT f.*, u.nom_boutique FROM factures f JOIN utilisateurs u ON f.utilisateur_id = u.id $where ORDER BY f.date_creation DESC LIMIT $limit OFFSET $offset");
        $stmt->execute($params);
        $factures = $stmt->fetchAll();

        echo json_encode(['success'=>true,'factures'=>$factures,'total'=>$total,'page'=>$page,'pages'=>ceil($total/$limit)]);
        break;

    case 'get':
        $id   = intval($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT f.*, u.nom_boutique, u.nom_proprietaire, u.prenom_proprietaire, u.telephone as boutique_tel, u.adresse as boutique_adresse, u.email as boutique_email FROM factures f JOIN utilisateurs u ON f.utilisateur_id = u.id WHERE f.id = ? AND f.utilisateur_id = ?");
        $stmt->execute([$id, $userId]);
        $facture = $stmt->fetch();
        if ($facture) echo json_encode(['success'=>true,'facture'=>$facture]);
        else echo json_encode(['success'=>false,'message'=>'Facture introuvable']);
        break;

    case 'update':
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT id FROM factures WHERE id = ? AND utilisateur_id = ?");
        $stmt->execute([$id, $userId]);
        if (!$stmt->fetch()) { echo json_encode(['success'=>false,'message'=>'Accès refusé']); exit; }

        $prix = floatval($_POST['prix_unitaire'] ?? 0);
        $qte  = intval($_POST['quantite'] ?? 1);

        $stmt = $pdo->prepare("UPDATE factures SET
            client_nom=?, client_prenom=?, client_telephone=?, imei=?, marque=?, modele=?, couleur=?,
            prix_unitaire=?, quantite=?, montant_total=?,
            garantie_duree=?, garantie_conditions=?,
            signature_vendeur=?, signature_client=?, notes=?
            WHERE id=? AND utilisateur_id=?");
        $stmt->execute([
            trim($_POST['client_nom']??''), trim($_POST['client_prenom']??''), trim($_POST['client_telephone']??''),
            trim($_POST['imei']??''), trim($_POST['marque']??''), trim($_POST['modele']??''), trim($_POST['couleur']??''),
            $prix, $qte, $prix*$qte,
            trim($_POST['garantie_duree']??''), trim($_POST['garantie_conditions']??''),
            $_POST['signature_vendeur']??null, $_POST['signature_client']??null,
            trim($_POST['notes']??''), $id, $userId
        ]);
        echo json_encode(['success'=>true,'message'=>'Facture modifiée avec succès']);
        break;

    case 'delete':
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM factures WHERE id=? AND utilisateur_id=?");
        $stmt->execute([$id, $userId]);
        echo json_encode(['success'=>true,'message'=>'Facture supprimée']);
        break;

    case 'stats':
        $stmt = $pdo->prepare("SELECT
            COUNT(*) as total_factures,
            COALESCE(SUM(montant_total),0) as chiffre_affaires,
            COALESCE(SUM(CASE WHEN MONTH(date_creation)=MONTH(NOW()) AND YEAR(date_creation)=YEAR(NOW()) THEN montant_total ELSE 0 END),0) as ca_mois,
            COUNT(CASE WHEN MONTH(date_creation)=MONTH(NOW()) AND YEAR(date_creation)=YEAR(NOW()) THEN 1 END) as factures_mois,
            COUNT(DISTINCT client_telephone) as total_clients
            FROM factures WHERE utilisateur_id=?");
        $stmt->execute([$userId]);
        $stats = $stmt->fetch();
        echo json_encode(['success'=>true,'stats'=>$stats]);
        break;

    default:
        echo json_encode(['success'=>false,'message'=>'Action non reconnue']);
}
?>
