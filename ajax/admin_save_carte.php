<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
auth_checkSessionJson();
require_once("../includes/db.php");
require_once("../config/config.php");

header('Content-Type: application/json');

if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
    $input = json_decode(file_get_contents('php://input'), true);
    $_POST = $input ?? [];
}

try {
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
    $categorie = $_POST["categorie"];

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
    $stmt = $pdo->prepare("INSERT INTO carte (nom, categorie, prix) VALUES (:nom, :categorie, :prix)");
    $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindValue(':prix', $prix, PDO::PARAM_STR);
    $stmt->bindValue(':categorie', $categorie, PDO::PARAM_STR);
    $stmt->execute();
    
    // ...after inserting into carte...
    $carte_id = $pdo->lastInsertId();

    if (!empty($_POST['description']) && is_array($_POST['description'])) {
        $stmtDesc = $pdo->prepare("INSERT INTO carte_descriptions (carte_id, description) VALUES (:carte_id, :description)");
        foreach ($_POST['description'] as $desc) {
            $desc = trim($desc);
            if ($desc !== '') {
                $stmtDesc->execute([
                    ':carte_id' => $carte_id,
                    ':description' => $desc
                ]);
            }
        }
    }  

    $carte_id = $pdo->lastInsertId();

    // if (!empty($_POST['description']) && is_array($_POST['description'])) {
    //     $stmtDesc = $pdo->prepare("INSERT INTO carte_descriptions (carte_id, description) VALUES (:carte_id, :description)");
    //     foreach ($_POST['description'] as $desc) {
    //         $desc = trim($desc);
    //         if ($desc !== '') {
    //             $stmtDesc->execute([
    //                 ':carte_id' => $carte_id,
    //                 ':description' => $desc
    //             ]);
    //         }
    //     }
    // }

    echo json_encode(["success" => true, "message" => "Plat enregistrée avec succès !"]);

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        // Doublon
        echo json_encode(["success" => false, "message" => "Ce plat existe déjà. Vous pouvez l'afficher ou le masquer en cliquant sur le petit bouton"]);
    } else {
         http_response_code(500);
        // Log interne seulement, message neutre
        error_log("Erreur admin_save_suggestions.php : " . $e->getMessage());
        echo json_encode(["success" => false, "message" => "Erreur interne. Veuillez réessayer."]);
    }  
} finally {
    $pdo = null;
    exit();
}