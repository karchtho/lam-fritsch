<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
require_once(__DIR__ . "/../includes/db.php");
require_once(__DIR__ . "/../config/config.php");

session_start();
if (!empty($_SESSION['admin'])) {
    header('Location: admin.php');
    exit();
}

$error = isset($_GET['error']) ? "Identifiants incorrects." : "";

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Connexion admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="shortcut icon" href="../assets/icons/favicon.svg" type="image/x-icon">
</head>
<body>
  
 <?php  require_once(__DIR__ . "/../includes/header.php"); ?>

  <main id="login-page">
  <h1>Connexion admin</h1>
  <?php if ($error): ?><p class="login-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form action="./process_login.php" method="post">
    <input type="text" name="username" placeholder="Utilisateur" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <button class="cta" type="submit" value="Se connecter">Se connecter</button>
  </form>
  </main>

  <?php require_once(__DIR__ . "/../includes/footer.php");?>
  
  <script src="../assets/js/global.js"></script>
</body>
</html>