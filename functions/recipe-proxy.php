<?php
header('Content-Type: application/json');

// Include configuration
require_once(__DIR__ . '/env_functions.php');
loadEnv(__DIR__ . '/../.env');

try {
    $apiKey = env('SPOONACULAR_API_KEY');
    
    if (!$apiKey || $apiKey === 'your_spoonacular_api_key_here') {
        throw new Exception('Spoonacular API key not configured');
    }
    
    // Get search parameters
    $query = $_GET['query'] ?? '';
    $number = $_GET['number'] ?? 6;
    $cuisine = $_GET['cuisine'] ?? '';
    $sort = $_GET['sort'] ?? 'random';
    
    // Build API URL parameters
    $params = [
        'number' => $number,
        'addRecipeInformation' => 'true',
        'fillIngredients' => 'true',
        'sort' => $sort,
        'apiKey' => $apiKey
    ];
    
    // Add optional parameters if provided
    if (!empty($query)) {
        $params['query'] = $query;
    }
    if (!empty($cuisine)) {
        $params['cuisine'] = $cuisine;
    }
    
    $url = "https://api.spoonacular.com/recipes/complexSearch?" . http_build_query($params);
    
    // Make cURL request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        throw new Exception('Curl error: ' . curl_error($ch));
    }
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        throw new Exception('API returned HTTP ' . $httpCode);
    }
    
    // Return the API response
    echo $response;
    
} catch (Exception $e) {
    error_log("Recipe API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'error' => 'Impossible de récupérer les recettes',
        'message' => $e->getMessage()
    ]);
}
?>