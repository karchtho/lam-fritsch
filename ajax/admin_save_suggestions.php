<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
auth_checkSessionJson();
require_once(__DIR__ . "/../includes/db.php");
require_once(__DIR__ . "/../config/config.php");

header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Si les données viennent d'un fetch JSON, les charger dans $_POST
if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
    $input = json_decode(file_get_contents('php://input'), true);
    $_POST = $input ?? [];
}

try {
    // Validation des champs
    if (
        !isset($_POST["plat"], $_POST["prix"]) ||
        trim($_POST["plat"]) === "" ||
        trim($_POST["prix"]) === ""
    ) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Champs manquants"]);
        exit();
    }

    // Nettoyage
    $nom = trim($_POST["plat"]);
    $prix = str_replace(",", ".", trim($_POST["prix"]));

    // Vérification du nom (sécurité & longueur)
    if (mb_strlen($nom) > 255) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Nom trop long (255 caractères max)"]);
        exit();
    }

    // Vérification du prix (strict format 0.00 à 99.99)
    if (!preg_match('/^\d{1,2}(\.\d{2})$/', $prix)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Format de prix invalide (ex: 8.50)"]);
        exit();
    }

    // Insertion sécurisée
    $stmt = $pdo->prepare("INSERT INTO suggestions (nom, prix) VALUES (:nom, :prix)");
    $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindValue(':prix', $prix, PDO::PARAM_STR);
    $stmt->execute();

    echo json_encode(["success" => true, "message" => "Suggestion enregistrée avec succès !"]);

    $pdo = null;

} catch (PDOException $e) {
    
    if ($e->getCode() === '23000') {
        // Doublon
        echo json_encode(["success" => false, "message" => "Cette suggestion existe déjà. Vous pouvez l'afficher ou la masquer en cliquant sur le petit bouton"]);
    } else {
        http_response_code(500);
        error_log("Erreur admin_save_suggestions.php : " . $e->getMessage());
        echo json_encode(["success" => false, "message" => "Erreur interne. Veuillez réessayer."]);
    }
}
