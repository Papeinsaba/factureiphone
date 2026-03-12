<?php
// auth.php - Authentification
require_once 'config.php';
setJsonHeaders();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ─── CONNEXION ───────────────────────────────────────────────
    case 'login':
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs']);
            exit;
        }

        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['username']      = $user['username'];
            $_SESSION['nom_boutique']  = $user['nom_boutique'];
            unset($user['password']);
            echo json_encode(['success' => true, 'message' => 'Connexion réussie', 'user' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Identifiants incorrects']);
        }
        break;

    // ─── DÉCONNEXION ─────────────────────────────────────────────
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Déconnexion réussie']);
        break;

    // ─── VÉRIFIER SESSION ────────────────────────────────────────
    case 'check':
        if (isset($_SESSION['user_id'])) {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT id, nom_boutique, nom_proprietaire, prenom_proprietaire, email, telephone, adresse, username FROM utilisateurs WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            echo json_encode(['success' => true, 'logged' => true, 'user' => $user]);
        } else {
            echo json_encode(['success' => true, 'logged' => false]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
}
?>
