<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
auth_checkSessionJson();
require_once(__DIR__ . "/../includes/db.php");
require_once(__DIR__ . "/../config/config.php");

header('Content-Type: application/json');

try{
    // Pour l'admin : on récupère TOUTES les suggestions
    $stmnt = $pdo->query("SELECT id, nom, prix, visible FROM suggestions ORDER BY nom");
    $suggestions = $stmnt->fetchAll(PDO::FETCH_ASSOC);
                       

    echo json_encode([
        "success" => true,
        "data" => $suggestions
    ]);


    } catch (PDOException $e) {
        error_log("Erreur dans suggestions_fetch.php : " . $e->getMessage());

        // http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Erreur lors de la récupération des suggestions.",
            "debug" => $e->getMessage() // facultatif, à retirer en prod
        ]);
    } finally {
            $pdo = null;
    }
?>