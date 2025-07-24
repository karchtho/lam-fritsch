<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/db.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/get_menus_du_jour.php"); 
require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/get_suggestions.php"); 
require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/get_carte.php"); 
$pdo = null;
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Carte et menus - L'ami Fritsch</title>
    <meta name="description" content="Découvrez la carte, les plats du jour et les suggestions du restaurant L'ami Fritsch à Ettendorf. Spécialités alsaciennes, tartes flambées, fait maison">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <link rel="icon" type="image/x-icon" href="/lami-fritsch/assets/icons/Favicon.svg">
    <link rel="stylesheet" href="/lami-fritsch/assets/css/style.css">
  </head>

  <body>

    <!-------------------- header ------------------------------>
    <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/header.php"); ?>

    <main id="carte-et-menus">
      
      <h1>Carte et menus</h1>

      <!------------------------ plats du jour --------------------------->


      <section id="plats-du-jour">
        <div class="bord"></div>
        <div class="centre">
          <div class="head">
            <h2 >Les plats du jour</h2>
            <div class="menu-plat-seul">
              <span >Menu - 11,50 €</span>
              <span >Plat seul - 9 €</span>
            </div>
          </div>
          <div class="cards-pdj">

          <?php if ($erreurPdj): ?>
            <div class="card-jour">
              <h3>Erreur</h3>
              <p><?= htmlspecialchars($erreurPdj) ?></p>
            </div>

          <?php elseif (!empty($menus)): ?>
            <?php foreach ($menus as $menu): ?>
              <div class="card-jour">
                <h3 class="jour"><?= htmlspecialchars($menu['jour']) ?></h3>
                <div class="frame">
                  <p class="entree"><?= nl2br(htmlspecialchars($menu['entree'])) ?></p>
                  <div class="trait"></div>
                  <p class="plat"><?= nl2br(htmlspecialchars($menu['plat'])) ?></p>
                </div>
              </div>
            <?php endforeach; ?>

          <?php else: ?>
            <div class="card-jour">
              <h3>Information</h3>
              <p>Aucun menu du jour n’est disponible pour le moment.</p>
            </div>
          <?php endif; ?>

        </div>
      </div>
      <div class="bord"></div>
    </section>

      <!------------------- suggestions ----------------------->
      <section class="carte-suggestions">
        <div class="bord"></div>
          <div class="centre">
            <h2 >Les suggestions</h2>
            <div class="cards-plats-suggestions">

              <?php if ($erreurSuggestions): ?>
                <div class="card-plats">
                  <p class="plat"><?= htmlspecialchars($erreurSuggestions) ?></p>
                </div>

              <?php elseif (empty($suggestions)): ?>  
                <div class="card-plats">
                  <p class="plat">Aucune suggestion disponible actuellement.</p>
                </div>

                <?php else:  ?>
                  <?php foreach ($suggestions as $sugg): ?>
                    <div class="card-plats">
                      <p class="plat"><?= htmlspecialchars($sugg['nom']) ?></p>
                      <div class="trait-prix">
                        <div class="trait-plats"></div>
                        <p class="prix"><?= htmlspecialchars(number_format($sugg['prix'], 2, ',', ' ')) ?> €</p>
                      </div> 
                    </div>
                  <?php endforeach; ?>
                  <?php endif; ?>
            </div>      
          </div>      
        <div class="bord"></div>
      </section>

      <!-- carte -->
<section class="carte-suggestions">
  <div class="bord"></div>
  <div class="centre">
    <h2>La carte</h2>

  
      <!-- titres pour filtres desktop -->
      <div class="filtre">
        <h3><button class="filtre-plats">Plats</button></h3>
        <h3><button class="filtre-tartes-flambees">Tartes flambées</button></h3>
        <h3><button class="filtre-desserts">Desserts</button></h3>
      </div>

      <?php if (!empty($erreurCarte)): ?>
        <div class="card-plats-suggestions">
          <h3>Erreur</h3>
          <p><?= htmlspecialchars($erreurCarte) ?></p>
        </div>
      <?php elseif (empty($carte)): ?>
        <div class="card-plats-suggestions">
          <h3>Information</h3>
          <p>Aucun plat disponible pour le moment.</p>
        </div>
      <?php else: ?>

      <!------------ Plats ---------->
      <h3 class="mobile">Plats</h3>
      <div class="plats-filtre">
        <div class="cards-plats-suggestions">
          <?php foreach ($carte as $plat): ?>
            <?php if ($plat['categorie'] === 'plats'): ?>
              <div class="card-plats">
                <p class="plat"><?= htmlspecialchars($plat['nom']) ?></p>
                <?php if (!empty($descriptions_by_carte[$plat['id']])): ?>
                  <ul class="description">
                    <?php foreach ($descriptions_by_carte[$plat['id']] as $desc): ?>
                      <li><?= htmlspecialchars($desc) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
                <div class="trait-prix">
                  <div class="trait-plats"></div>
                  <p><?= number_format($plat['prix'], 2, ',', ' ') ?> €</p>
                </div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>

      <!-------------- Tartes flambées ------------>
      <h3 class="mobile">Tartes flambées</h3>
      <div class="tartes-flambees">
        <div class="cards-plats-suggestions">
          <?php foreach ($carte as $plat): ?>
            <?php if ($plat['categorie'] === 'tartes_flambees'): ?>
              <div class="card-plats">
                <p class="plat"><?= htmlspecialchars($plat['nom']) ?></p>
                <?php if (!empty($descriptions_by_carte[$plat['id']])): ?>
                  <ul class="description">
                    <?php foreach ($descriptions_by_carte[$plat['id']] as $desc): ?>
                      <li><?= htmlspecialchars($desc) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
                <div class="trait-prix">
                  <div class="trait-plats"></div>
                  <p><?= number_format($plat['prix'], 2, ',', ' ') ?> €</p>
                </div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>

      <!----------------- Desserts ----------------->
      <h3 class="mobile">Desserts</h3>
      <div class="desserts">
        <div class="cards-plats-suggestions">
          <?php foreach ($carte as $plat): ?>
            <?php if ($plat['categorie'] === 'desserts'): ?>
              <div class="card-plats">
                <p class="plat"><?= htmlspecialchars($plat['nom']) ?></p>
                <?php if (!empty($descriptions_by_carte[$plat['id']])): ?>
                  <ul class="description">
                    <?php foreach ($descriptions_by_carte[$plat['id']] as $desc): ?>
                      <li><?= htmlspecialchars($desc) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
                <div class="trait-prix">
                  <div class="trait-plats"></div>
                  <p><?= number_format($plat['prix'], 2, ',', ' ') ?> €</p>
                </div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>

    <?php endif; ?>
  </div>
  <div class="bord"></div>
</section>
      <a class="cta" href="/lami-fritsch/pages/reservations.php">Réservations</a>
      
    </main>

    <!-- footer -->
    <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/footer.php"); ?> 

    <script src="/lami-fritsch/assets/js/global.js"></script>
    <script src="/lami-fritsch/assets/js/intersectionobserver.js"></script>
    <script src="/lami-fritsch/assets/js/filtres.js"></script>
  </body>
</html>


