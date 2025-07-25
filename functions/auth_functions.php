<?php 
// Démarre une session

function auth_checkSession() {   
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }    
    if (empty($_SESSION['admin'])) {
        header('Location: /lami-fritsch/admin/login.php');
        exit();
    }
} 

function auth_checkSessionJson() {   
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['admin'])) {
        echo json_encode(['success' => false, 'message' => 'Non autorisé']);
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
    session_unset();
    session_destroy();
    header('Location: ./login.php');
    exit();
}
?>