<?php 
require_once(__DIR__ . '/session_config.php');
// Démarre une session

function auth_checkSession() {   
    if (!secureSessionStart()) {
        header('Location: /admin/login.php');
        exit();
    }    
    if (empty($_SESSION['admin'])) {
        header('Location: /admin/login.php');
        exit();
    }
} 

function auth_checkSessionJson() {   
    if (!secureSessionStart()) {
        echo json_encode(['success' => false, 'message' => 'Session expirée']);
        exit();
    }
    if (empty($_SESSION['admin'])) {
        echo json_encode(['success' => false, 'message' => 'Non autorisé']);
        exit();
    } 
}

function auth_login($user, $pass, $pdo) {
    // Démarrer la session sécurisée
    secureSessionStart();

    // Préparer la requête
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$user]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérification du mot de passe
    if ($admin && password_verify($pass, $admin['password'])) {
        // Régénérer l'ID de session pour sécurité
        regenerateSession();
        
        $_SESSION['admin'] = [
            'id' => $admin['id'],
            'username' => $admin['username']
        ];
        $_SESSION['last_activity'] = time();
        return true;
    }
    
    return false;
}


function auth_logout() {
    session_unset();
    session_destroy();
    header('Location: ./login.php');
    exit();
}
?>