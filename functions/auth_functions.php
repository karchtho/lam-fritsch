<?php 
// Démarre une session
function start_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function auth_checkSession() {   
    session_start();
    if (empty($_SESSION['admin'])) {
        header('Location: login.php');
        exit();
    }
} 

function auth_login($user, $pass, $pdo) {
    // Démarrer la session si elle n'existe pas déjà
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Préparer la requête
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$user]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérification du mot de passe
    if ($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['admin'] = [
            'id' => $admin['id'],
            'username' => $admin['username']
        ];
        return true;
    }
    
    return false;
}


function auth_logout() {
    start_session();
    session_destroy();
    header('Location: login.php');
    exit();
}
?>