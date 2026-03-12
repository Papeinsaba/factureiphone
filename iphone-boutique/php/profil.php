<?php
require_once 'config.php';
setJsonHeaders();

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$userId = checkAuth();
$pdo    = getDB();

switch ($action) {

    case 'get':
        $stmt = $pdo->prepare("SELECT id, nom_boutique, nom_proprietaire, prenom_proprietaire, email, telephone, adresse, username, date_creation FROM utilisateurs WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        echo json_encode(['success' => true, 'user' => $user]);
        break;

    case 'update':
        $nom_boutique        = trim($_POST['nom_boutique'] ?? '');
        $nom_proprietaire    = trim($_POST['nom_proprietaire'] ?? '');
        $prenom_proprietaire = trim($_POST['prenom_proprietaire'] ?? '');
        $email               = trim($_POST['email'] ?? '');
        $telephone           = trim($_POST['telephone'] ?? '');
        $adresse             = trim($_POST['adresse'] ?? '');

        if (!$nom_boutique || !$nom_proprietaire || !$email) {
            echo json_encode(['success' => false, 'message' => 'Champs obligatoires manquants']);
            exit;
        }
        $stmtCheck = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND id != ?");
        $stmtCheck->execute([$email, $userId]);
        if ($stmtCheck->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE utilisateurs SET nom_boutique=?, nom_proprietaire=?, prenom_proprietaire=?, email=?, telephone=?, adresse=? WHERE id=?");
        $stmt->execute([$nom_boutique, $nom_proprietaire, $prenom_proprietaire, $email, $telephone, $adresse, $userId]);
        $_SESSION['nom_boutique'] = $nom_boutique;
        echo json_encode(['success' => true, 'message' => 'Profil mis à jour avec succès']);
        break;

    case 'change_credentials':
        $ancien_password    = $_POST['ancien_password']   ?? '';
        $nouveau_username   = trim($_POST['nouveau_username']  ?? '');
        $nouveau_password   = $_POST['nouveau_password']  ?? '';
        $confirmer_password = $_POST['confirmer_password'] ?? '';

        if (!$ancien_password) {
            echo json_encode(['success' => false, 'message' => "L'ancien mot de passe est requis"]);
            exit;
        }

        // Vérifier ancien mot de passe
        $stmt = $pdo->prepare("SELECT password, username FROM utilisateurs WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!password_verify($ancien_password, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'Ancien mot de passe incorrect']);
            exit;
        }

        $updates  = [];
        $params   = [];
        $messages = [];

        // Mise à jour username
        if ($nouveau_username) {
            // Vérifier unicité
            $stmtCheck = $pdo->prepare("SELECT id FROM utilisateurs WHERE username = ? AND id != ?");
            $stmtCheck->execute([$nouveau_username, $userId]);
            if ($stmtCheck->fetch()) {
                echo json_encode(['success' => false, 'message' => "Ce nom d'utilisateur est déjà pris"]);
                exit;
            }
            $updates[] = 'username = ?';
            $params[]  = $nouveau_username;
            $messages[] = "Nom d'utilisateur mis à jour";
        }

        // Mise à jour mot de passe
        if ($nouveau_password) {
            if (strlen($nouveau_password) < 6) {
                echo json_encode(['success' => false, 'message' => 'Le mot de passe doit avoir au moins 6 caractères']);
                exit;
            }
            if ($nouveau_password !== $confirmer_password) {
                echo json_encode(['success' => false, 'message' => 'Les mots de passe ne correspondent pas']);
                exit;
            }
            $updates[] = 'password = ?';
            $params[]  = password_hash($nouveau_password, PASSWORD_DEFAULT);
            $messages[] = 'Mot de passe mis à jour';
        }

        if (empty($updates)) {
            echo json_encode(['success' => false, 'message' => 'Aucune modification à effectuer']);
            exit;
        }

        $params[] = $userId;
        $sql = "UPDATE utilisateurs SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        if ($nouveau_username) $_SESSION['username'] = $nouveau_username;

        echo json_encode(['success' => true, 'message' => implode(' + ', $messages)]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
}
?>
