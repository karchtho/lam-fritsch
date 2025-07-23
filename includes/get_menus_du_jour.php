<?php

$erreurPdj = null; 

if (!isset($pdo) || $pdo === null) {
    $erreurPdj = "Connexion à la base de données impossible.";
    return;
}

try {

    $sql = "SELECT m.jour, e.nom AS entree, p.nom AS plat
            FROM menus_du_jour m
            JOIN entrees e ON m.entree_id = e.id
            JOIN plats p ON m.plat_id = p.id
            ORDER BY FIELD(m.jour,'Mercredi','Jeudi','Vendredi')";
    $menus = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {
    error_log("Erreur dans get_menu_du_jour.php : " . $e->getMessage());
    $erreurPdj = "Impossible de récupérer les menus du jour pour le moment.";
}
