<?php
function secureSessionStart() {
    // Only set session options if session hasn't started yet
    if (session_status() === PHP_SESSION_NONE) {
        // Session configuration for security
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        
        // Don't force secure for local development
        // ini_set('session.cookie_secure', 1); 
        
        // Session timeout (30 minutes)
        ini_set('session.gc_maxlifetime', 1800);
        ini_set('session.cookie_lifetime', 1800);
        
        session_start();
    }
    
    // Check for session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
        session_unset();
        session_destroy();
        return false;
    }
    
    $_SESSION['last_activity'] = time();
    return true;
}

function regenerateSession() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}
?>