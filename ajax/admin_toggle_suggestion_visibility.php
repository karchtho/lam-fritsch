<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
require_once(__DIR__ . '/../functions/error_functions.php');
auth_checkSessionJson();
require_once(__DIR__ . "/../includes/db.php");
require_once(__DIR__ . "/../config/config.php");

header('Content-Type: application/json');


try {

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'], $data['visible'])) {
    echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
    exit();
}

$stmt = $pdo->prepare("UPDATE suggestions SET visible = :visible WHERE id = :id");
$stmt->execute([':visible' => $data['visible'], ':id' => $data['id']]);
echo json_encode([
    'success' => true
]);

} catch (PDOException $e) {
    json_error($e, "Erreur dans le fichier toggle_sugg_visibility", "Erreur lors de la modification de visibilité d'un suggestions");
} finally {
    $pdo = null;
    exit();
}

?>