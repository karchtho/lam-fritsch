<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
require_once(__DIR__ . '/../functions/error_functions.php');
auth_checkSessionJson();
require_once("../includes/db.php");
require_once("../config/config.php");

header('Content-Type: application/json');

$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['nom']) || !isset($input['prix'])) {
    echo json_encode(["success" => false, "error" => "Données incomplètes"]);
    exit;
}

$nom = trim($input['nom']);
$prix = trim($input['prix']);

// Mise à jour de l'entrée dans la BDD (insensible à la casse)
try {
    $stmt = $pdo->prepare("UPDATE suggestions SET nom = :nom, prix = :prix WHERE nom = :nom");
    $stmt->execute([
        ':nom' => $nom,
        ':prix' => $prix
    ]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "message" => "Suggestion mise à jour avec succès."]);
    } else {
        echo json_encode(["success" => false, "error" => "Aucune suggestion correspondante trouvée."]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => "Erreur SQL : " . $e->getMessage()]);
}
?>