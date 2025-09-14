<?php
require_once(__DIR__ . '/../functions/auth_functions.php');
auth_checkSession();

require_once(__DIR__ . "/../includes/db.php");
require_once(__DIR__ . "/../config/config.php");



// Récupérer les entrées et plats existants
try {
  $entrees = $pdo->query("SELECT id, nom FROM entrees ORDER BY nom")->fetchAll();
  $plats = $pdo->query("SELECT id, nom FROM plats ORDER BY nom")->fetchAll();
  // $suggestions = $pdo->query("SELECT id, nom, prix, visible FROM suggestions ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
  // $platsCarte = $pdo->query("SELECT id, nom, prix, visible FROM carte ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

  $pdo = null;

} catch (PDOException $e) {
  error_log("Erreur BDD admin.php : " . $e->getMessage());
  die("Une erreur est survenue. Veuillez réessayer plus tard. " . htmlspecialchars($e->getMessage()));
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="shortcut icon" href="../assets/icons/favicon.svg" type="image/x-icon">
</head>
<body>

 <?php require_once(__DIR__ . "/../includes/header.php");
 ?>

  <div class="confirm-display">
    <p class="texte-confirm"></p>
    <div class="btn">
      <button id="confirm-visibility-oui" class="cta" name="action" value="oui" type="button">Oui</button>
      <button id="confirm-visibility-non" class="cta" name="action" value="non" type="button">Non</button>
    </div>
  </div>

  <div class="validation-card">
    <p class="validation"></p>
    <div class="validation-button-container"></div>
  </div>

  <div id="utilities">
    <a class="cta gestion" href="./admin_gestion.php"><img src="../assets/icons/gestion.svg" alt=""></a>
    <a class="cta logout" href="./logout.php"><img src="../assets/icons/logout.svg" alt=""></a>
  </div> 
  <main id="admin-page">
    <h1>Admin</h1>

      <section id="plats-du-jour-admin">
        <h2>Plats du jour</h2>

        <form id="pdj-form" method="POST" action="">
          <?php foreach (['Mercredi','Jeudi','Vendredi'] as $jour): ?>
            <fieldset>
              <legend><?= $jour ?></legend>
              <label for="newStarter<?= htmlspecialchars($jour) ?>">Entrée :</label>
              <input class="check-error" type="text" autocomplete="off" id="newStarter<?= htmlspecialchars($jour) ?>" name="entree_nouvelle[<?= $jour ?>]" list="entrees-list">
              <label for="newDish<?= htmlspecialchars($jour) ?>">Plat :</label>
              <input class="check-error" type="text" autocomplete="off" id="newDish<?= htmlspecialchars($jour) ?>" name="plat_nouveau[<?= $jour ?>]" list="plats-list">
            </fieldset>
          <?php endforeach; ?>

          <datalist id="entrees-list">
            <?php foreach ($entrees as $entree): ?>
              <option value="<?= htmlspecialchars($entree['nom']) ?>">
            <?php endforeach; ?>
          </datalist>
          <datalist id="plats-list">
            <?php foreach ($plats as $plat): ?>
              <option value="<?= htmlspecialchars($plat['nom']) ?>">
            <?php endforeach; ?>
          </datalist>

          <button class="cta" type="submit">Enregistrer les pats du jour</button>
        </form>
      </section>

      <!-- Formulaire Suggestions -->
      <section id="suggestions-admin">
        <h2>Suggestions</h2>
        
        <form method="POST" action="" id="suggestions-form">

          <fieldset id="suggestion-fields">
            <div id="suggestion-input">
              <label for="suggestion">Plat :</label>
              <input class="check-error" autocomplete="off" type="text" name="suggestion" id="suggestion" list="suggestions-list-datalist">
              <datalist id="suggestions-list-datalist"></datalist>
            </div>
            <div id="suggestion-price">
              <label for="suggestionPrice">Prix :</label>
              <input class="check-error" type="text" name="suggestion_price" id="suggestionPrice">
            </div>  
            <div class="mini-btn-container" id="suggestion-btn-container"></div>
          </fieldset>
          
          <button type="submit" class="cta send">Enregistrer la suggestion</button>
        </form>
      </section>

      <section id="carte-admin">
        <h2>Carte</h2>
        <p class="message-carte"></p>

          <form action="" method="post" id="carte-form">

            <fieldset id="carte-fields" class="carte-list">
              <div class="carte-list-un">

                <label for="carte-plat">Plat :</label>
                <input class="check-error" type="text" autocomplete="off" name="cartePlat" id="carte-plat" list="carte-list-datalist">
                <datalist id=carte-list-datalist></datalist>
                  <label for="carteDescription">Descriptions :</label>
                  <input class="check-error" type="text" name="carteDescriptions[]" class="carte-description-input" id="carteDescription">
                <div id="carte-desc-btn-container">
                  <button type="button" id="add-description-btn" class="cta">+ Ajouter un champ</button>
                  <button type="button" id="remove-description-btn" class="cta">- Retirer les champs</button>
                </div>
              </div>

              <div class="carte-list-deux">

                <label for="carteCategory">Catégorie :</label>
                <select id="carteCategory" name="categorie">
                  <option value="plats">Plats</option>
                  <option value="tartes_flambees">Tarte flambées</option>
                  <option value="desserts">Desserts</option>
                  <option id="spare" value="spare"></option>
                </select>
    
                <label for="cartePrice">Prix :</label>
                <input class="check-error" type="text" name="cartePrix" id="cartePrice">
                <div class="mini-btn-container" id="carte-btn-container"></div>

              </div>

            </fieldset>

            <button type="submit" class="cta send">Enregistrer le plat</button>

          </form>
      </section>

    <!-- Section Recettes -->
    <section id="recipes-admin">
      <div class="recipe-header">
        <h2>Inspiration Recettes Aléatoires</h2>
        <p>Découvrez des recettes françaises et européennes pour inspirer votre menu</p>
      </div>
        <fieldset>
          <div class="recipe-controls">
            <button class="cta" id="refresh-recipes">🎲 Nouvelles recettes</button>
          </div>
          
          <div class="recipes-container">
            <div class="recipe-cards"></div>
          </div>
      </fieldset>
    </section>

    <div class="cats">
      <div class="chats"></div>
      <button class="cta" id="reload">Reload</button>
    </div>

  </main>
  
<?php require_once(__DIR__ . "/../includes/footer.php"); ?>

  

    <script src="../assets/js/cats.js"></script>
    <script src="../assets/js/recipes.js"></script>
    <script src="../assets/js/utilities.js"></script>
    <script src="../assets/js/global.js"></script>
    <script src="../assets/js/admin.js"></script>

</body>
</html>
