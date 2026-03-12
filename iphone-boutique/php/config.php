<?php
// config.php - Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Modifier selon votre config
define('DB_PASS', '');             // Modifier selon votre config
define('DB_NAME', 'boutique_iphone');
define('APP_NAME', 'iPhone Facture Pro');
define('APP_VERSION', '1.0.0');

// Connexion PDO
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur de connexion BDD: ' . $e->getMessage()]);
            exit;
        }
    }
    return $pdo;
}

// Démarrer la session
session_start();

// Headers JSON pour les API
function setJsonHeaders() {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
    header('Access-Control-Allow-Headers: Content-Type');
}

// Vérifier si l'utilisateur est connecté
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Non authentifié']);
        exit;
    }
    return $_SESSION['user_id'];
}

// Générer numéro de facture unique
function genererNumeroFacture($pdo, $userId) {
    $annee = date('Y');
    $mois  = date('m');
    $stmt  = $pdo->prepare("SELECT COUNT(*) FROM factures WHERE utilisateur_id = ? AND YEAR(date_creation) = ? AND MONTH(date_creation) = ?");
    $stmt->execute([$userId, $annee, $mois]);
    $count = $stmt->fetchColumn() + 1;
    return 'FAC-' . $annee . $mois . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
}
?>
