<?php
$server = "127.0.0.1";
$utilisateur = "root";
$motdepasse = "";
$baseDeDonnees = "restaurant";

try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=restaurant;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur lors de la connexion a la base de donnée" . $e->getMessage();
}
?>

