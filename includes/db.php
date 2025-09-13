<?php
require_once(__DIR__ . '/../functions/env_functions.php');
loadEnv(__DIR__ . '/../.env');

$server = env('DB_HOST');
$port = env('DB_PORT');
$utilisateur = env('DB_USERNAME');
$motdepasse = env('DB_PASSWORD');
$baseDeDonnees = env('DB_NAME');
$charset = env('DB_CHARSET');

$dsn = "mysql:host=$server;port=$port;dbname=$baseDeDonnees;charset=$charset";

try {
    $pdo = new PDO($dsn, $utilisateur, $motdepasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("Erreur lors de la connexion à la base de donnée : " . $e->getMessage());
    $pdo = null;
    $pdoError = true;
}
?>

