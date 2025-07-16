<?php
$server = "192.168.1.35";
$port = "3306";
$utilisateur = "root";
$motdepasse = "1357";
$baseDeDonnees = "restaurant";
$charset = "utf8";

$dsn = "mysql:host=$server;port=$port;dbname=$baseDeDonnees;charset=$charset";

try {
    $pdo = new PDO($dsn, $utilisateur, $motdepasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur lors de la connexion à la base de donnée : " . $e->getMessage();
}
?>

