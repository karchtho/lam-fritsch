<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>L'ami Fritsch - Restaurant winstub familiale</title>
    <meta name="description" content="Situé au coeur de la plaine d’Alsace, toute l’équipe de l’Ami Fritsch a le plaisir de vous accueillir dans une winstub  familiale.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <link rel="icon" type="image/x-icon" href="./assets/icons/Favicon.svg">
    <link rel="stylesheet" href="./assets/css/styleguide.css">
    <link rel="stylesheet" href="./assets/css/globals.css">
    <link rel="stylesheet" href="./assets/css/index.css">
</head>


  <body>

  <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/header.php"); ?>

<main class="index">
   
      <!------------------------- hero --------------------->

      <section id="hero">

        <div class="texte">
          <h1>Restaurant<br>L’ami Fritsch</h1>
          <h2>Saveurs d’Alsace au cœur de votre assiette</h2>
          <p>Un cadre chaleureux, des plats généreux, et une équipe qui vous accueille comme à la maison.</p>
          <div class="call-to-action"> 
            <a href="./reservations.php" class="cta" id="un">Réservez une table</a>
            <a href="./carte-et-menus.php" class="cta" id="deux">Consulter la carte</a>
          </div> 
        </div>
       
        <img class="cigogne" src="./assets/img/svg/cigogne-blanche-seule-mirror.svg" alt="Cigogne du logo, en filigrane, et mirroir">
      
      </section>

      <!--------------------------------- about --------------------------------------->

      <section class="about">

        <img
          src="./assets/img/index-maison-colombage-730.webp"
          srcset="
            ./assets/img/index-maison-colombage-730.webp 730w,
            ./assets/img/index-maison-colombage-1200.webp 1024w
          "
          sizes="(max-width: 1024px) 100vw, 1024px"
          alt="Photo de l'extérieur du restaurant"
          loading="lazy">

          <div class="texte">
          <h2>Winstub familliale depuis 2021</h2>
          <p>Situé au cœur de la plaine d’Alsace, toute l’équipe de l’Ami 
            Fritsch a le plaisir de vous accueillir dans un cadre typique et convivial. 
            Cette <strong>winstub familiale</strong> et authentique vous propose une carte régionale de spécialités 
            Alsaciennes ainsi que des suggestions gourmandes et originales <strong>“fait-maison”</strong>et élaborées 
            avec des produits locaux.
          </p>
          <a class="cta" href="carte-et-menus.php">Carte et menus</a>
        </div>
      </section>

      <!-- reservation -->
      <section class="reservations">
        <div class="texte">
          <h2>Des plats délicieux</h2>
          <p>
            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nobis obcaecati mollitia
            esse voluptate expedita. Odio harum, eveniet voluptas dolore ab 
            voluptatem molestiae perspiciatis et distinctio natus rerum maiores 
            sit nisi. Lorem ipsum dolor sit amet consectetur adipisicing elit.
          </p>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.
             Recusandae reiciendis id rerum omnis sapiente distinctio, 
            voluptatibus excepturi architecto quibusdam!</p>
          <a class="cta" href="reservations.php">Réservations</a>
        </div>
        <img
          src="./assets/img/index-tarte-flambée-730.webp"
          srcset="
            ./assets/img/index-tarte-flambée-730.webp 730w,
            ./assets/img/index-tarte-flambée-1200.webp 1024w
          "
          sizes="(max-width: 1024px) 100vw, 1024px"
          alt="Photo d'une tarte flambée"
          loading="lazy">

      </section>

      <!--------------------------------------- contact ----------------------------------->

      <section class="groupe">

        <img
          src="./assets/img/index-groupe-730.webp"
          srcset="
            ./assets/img/index-groupe-730.webp 730w,
            ./assets/img/index-groupe-1200.webp 1024w
          "
          sizes="(max-width: 1024px) 100vw, 1024px"
          alt="Photo de la salle du restaurant avec les table organisées pour acueillir un groupe"
          loading="lazy"> 

         <div class="texte">
          <h2> Groupes, événements spéciaux.</h2>
          <p>Notre espace nous permet d'accueillir des groupes 
            jusqu'à 100 personnes. Pour vos mariages, conférences, 
            fêtes de fin d'année, n'hésitez pas à nous contacter directement 
            en cliquant sur le bouton ci-dessous. Nous organiserons votre événement 
            avec vous et proposerons un menu sur mesure.
          </p>
          <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. 
            Ducimus debitis ratione 
            blanditiis minus sit inventore officia enim, et molestiae 
            maiores amet vel deserunt ab illo autem nisi accusantium recusandae nemo?
          </p>
          <a class="cta" href="contact.php">Groupes</a>
        </div>
      </section>
    </main>

    <!--------------------- footer ------------------>
    <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/footer.php"); ?>
    <!-- JavaScript -->
    <script src="./assets/js/global.js"></script>
  </body>

  </html>


