<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
auth_checkSessionJson();
require_once(__DIR__ . "/../includes/db.php");
require_once(__DIR__ . "/../config/config.php");

header('Content-Type: application/json');


try {
    // Récupère tous les plats pour l'admin
    $carte = $pdo->query("SELECT id, nom, prix, ordre, visible, categorie FROM carte ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

    // Pour chaque plat, récupère ses descriptions
    foreach ($carte as &$plat) {
        $stmtDesc = $pdo->prepare("SELECT id, description FROM carte_descriptions WHERE carte_id = ?");
        $stmtDesc->execute([$plat['id']]);
        $plat['descriptions'] = $stmtDesc->fetchAll(PDO::FETCH_ASSOC);
    }
    unset($plat);

     echo json_encode([
        "success" => true,
        "data" => $carte
    ]);

} catch (PDOException $e) {
        error_log("Erreur dans suggestions_fetch.php : " . $e->getMessage());

        // http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Erreur lors de la récupération de la carte.",
            "debug" => $e->getMessage() // facultatif, à retirer en prod
        ]);
    } finally {
            $pdo = null;
    }
?>