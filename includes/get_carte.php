<?php

$erreurCarte = null;

if (!isset($pdo) || $pdo === null) {
    $erreurCarte = "Connexion à la base de données impossible.";
    return;
}

try{
    // Fetch all plats
    $stmt = $pdo->query("SELECT * FROM carte WHERE visible = 1 ORDER BY categorie, ordre, nom");
    $carte = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch all descriptions
    $stmt = $pdo->query("SELECT carte_id, description FROM carte_descriptions ORDER BY id");
    $descs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Group descriptions by carte_id
    $descriptions_by_carte = [];
    foreach ($descs as $desc) {
        $descriptions_by_carte[$desc['carte_id']][] = $desc['description'];
    }
} catch (PDOException $e) {
    error_log("Erreur dans get_carte.php : " . $e->getMessage());
    $erreurCarte = "Impossible de récupérer la carte pour le moment.";
}

?>