<?php
function json_error($e, $logMessage, $errorMessage ) {
    error_log($logMessage . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => $errorMessage,
        "debug" => $e->getMessage()  // à retirer en prod
    ]);
}

?>