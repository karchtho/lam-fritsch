<?php
function handleError($message, $logMessage = null, $httpCode = 500, $isJson = true) {
    // Log error for debugging
    if ($logMessage) {
        error_log($logMessage);
    }
    
    // Set HTTP status code
    http_response_code($httpCode);
    
    if ($isJson) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $message]);
    } else {
        echo htmlspecialchars($message);
    }
    
    exit();
}

function handleSuccess($message, $data = null, $isJson = true) {
    if ($isJson) {
        header('Content-Type: application/json');
        $response = ['success' => true, 'message' => $message];
        if ($data !== null) {
            $response['data'] = $data;
        }
        echo json_encode($response);
    } else {
        echo htmlspecialchars($message);
    }
    
    exit();
}
?>