<?php
header('Content-Type: application/json');

// Inclure la configuration avec la clé API
require_once(__DIR__ . '/env_functions.php');
loadEnv(__DIR__ . '/../.env');
$apiKey = env('API_KEY');

try {
// Prépare la requête cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.thecatapi.com/v1/images/search?size=med&mime_types=jpg&format=json&has_breeds=true&order=RANDOM&page=0&limit=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "x-api-key: " . $apiKey
]);

$response = curl_exec($ch);

if(curl_errno($ch)){
    http_response_code(500);
    echo json_encode(["error" => "Erreur serveur"]);
} else {
    echo $response;
}

curl_close($ch);

} catch (Exception $e) {
    error_log("Cat API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Impossible de récupérer les chats"]);
}

?>