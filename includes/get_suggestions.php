<?php
$suggestions = [];
$erreurSuggestions = null;

if (!isset($pdo) || $pdo === null) {
    $erreurSuggestions = "Connexion à la base de données impossible.";
    return;
}

try {
    $suggestions = $pdo->query("SELECT id, nom, prix FROM suggestions WHERE visible = 1 ORDER BY nom")
                       ->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erreur dans get_suggestions.php : " . $e->getMessage());
    $erreurSuggestions = "Impossible de récupérer les suggestions pour le moment.";
}
?>