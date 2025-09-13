<?php require_once(__DIR__ . "/../config/config.php"); ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Réservation de groupe - L'ami Fritsch</title>
    <meta name="description" content="Contactez L'ami Fritsch pour organiser vos événements, réserver pour votre groupe.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <link rel="icon" type="image/x-icon" href="/assets/icons/Favicon.svg">
    <link rel="stylesheet" href="/assets/css/style.css">

</head>
  <body>

    <!----------------------- header -------------------------------------->
    <?php require_once(__DIR__ . "/../includes/header.php"); ?>



    <main>

      <!--------------------- Introduction ---------------------->
      
      <h1>Groupe</h1>

      <section class="intro">
        <div class="gauche">
          <p>L’équipe de l’ami Fritsch se tient à 
            votre disposition pour organiser votre 
            déjeuner ou dîner d’affaires, repas de 
            fin d’année, mariage, anniversaire...
          </p>
          <p>
            N’hésitez pas à nous contactez à travers le formulaire suivant ou par téléphone au 03.68.03.81.67.
          </p>
        </div>
        <div class="droite">
          <p>
            Nous pouvons accueillir jusqu’à 100 personnes.
            Nous disposons d’un espace en mezzanine pouvant 
            accueillir jusqu’à 30 personnes, et proposons la 
            privatisation du restaurant à partir de 50 personnes.
          </p>

          <p>
            Nous nous ferons un plaisir de discuter des votre événement et de prévoir LE menu adapté avec vous !
          </p>
        </div>
      </section>

      <!--------------------- photos --------------------->

<section class="photo-grid">
        <div class="photo-container">
          <img class="un"
            src="../assets/img/contacts-party-490.webp"
            srcset="
              ../assets/img/contacts-party-490.webp 490w,
              ../assets/img/contacts-party-1380.webp 800w
            "
            sizes="(max-width: 1024px) 490px, 800px"
            alt="Photos de groupe avec buffet de desserts"
            loading="lazy">
        </div>

        <div class="photo-container">
          <img class="deux"
            src="../assets/img/contacts-dressage-groupe-490.webp"
            srcset="
              ../assets/img/contacts-dressage-groupe-490.webp 490w,
              ../assets/img/contacts-dressage-groupe-1380.webp 800w
            "
            sizes="(max-width: 1024px) 490px, 800px"
            alt="Photo d'assiettes en cours de dressage, pour un groupe"
            loading="lazy">
        </div>
        <div class="photo-container">
          <img class="trois"
            src="../assets/img/contacts-sanglier-broche-490.webp"
            srcset="
              ../assets/img/contacts-sanglier-broche-490.webp 490w,
              ../assets/img/contacts-sanglier-broche-1380.webp 800w
            "
            sizes="(max-width: 1024px) 490px, 800px"
            alt="Photo de sangliers à la broche"
            loading="lazy">
        </div>
        <div class="photo-container">
          <img class="quatre"
            src="../assets/img/contacts-birthday-490.webp"
            srcset="
              ../assets/img/contacts-birthday-490.webp 490w,
              ../assets/img/contacts-birthday-1380.webp 800w
            "
            sizes="(max-width: 1024px) 490px, 800px"
            alt="Photo du coin stammtisch préparé pour un anniversaire"
            loading="lazy">
        </div>
      </section>

      <!--------------------- Formulaire ---------------------->

      <section class="form-container" id="contact">
  
          <form action="" method="post">
            <h2>Réservations</h2>
            <p class="rgpd">Les champs marquées d’un astérisque sont obligatoires</p>
            <div class="nom-prenom">
              <div class="nom">
                <label for="lastName" >Nom de famille :</label>
                <input type="text" id="lastName" name="last_name" placeholder="Nom*" aria-required="true">
              </div>
              <div class="prenom">
                <label for="firstName">Prénom :</label>
                <input type="text" id="firstName" name="first-name" placeholder="Prénom*"  aria-required="true">
              </div>
            </div>
            <div class="elements">
              <div>
                <label for="email">Adress e-mail :</label>
                <input type="email" id="email" name="email" placeholder="E-mail*"  aria-required="true">
              </div>
              <div>
                <label for="phoneNumber">Numéro de téléphone :</label>
                <input type="tel" id="phoneNumber" name="phone-number" placeholder="Téléphone">
              </div>
            </div>
            <div class="date-heure">
              <label for="dateTime">Date et heure :</label>
              <input type="datetime-local" id="dateTime" name="date_time">
            </div>
            <div class="elements">
              <div>
                <label for="groupSize">Taille du groupe :</label>
                <input type="number" id="groupSize" name="group_size" placeholder="Taille du groupe (de 16 à 100) *" min="16" max="100" aria-required="true">
              </div>
              <div>
                <label for="eventType">Type d'événnement :</label>
                <input type="text" id="eventType" name="event_type" placeholder="Type d'événement" >
              </div>
            </div>
            <label for="message">Message :</label>
            <textarea name="message" id="message" placeholder="Message" rows="10" ></textarea>
            <div class="news">
              <input type="checkbox" id="subscribeNews" name="subscribe_news" value="newsletter" />
              <label for="subscribeNews">
                J’accepte de recevoir des offres et communication du restaurant par e-mail.
              </label>
            </div>
            <button class="cta" type="submit" value="">Envoyer</button>
            <div class="validation-card">
              <p class="validation"></p>
              <div class="validation-button-container"></div>
            </div>
            <p class="rgpd">
              Les informations recueillies via ce formulaire sont destinées
              à L'ami Fritsch pour la gestion de votre demande et pour vous 
              envoyer des informations et offres, si vous le souhaitez. 
              Conformément au RGPD, vous disposez de droits sur vos données. 
              Pour plus de détails, consultez notre politique de protection des données.
            </p>
            <p class="rgpd">
              Ce site est protégé par reCAPTCHA et les
              <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">règles de confidentialité</a>
              et les
              <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer">conditions d'utilisation</a>
              de Google s'appliquent.
            </p>
          </form>
     
      </section>

      <!--------------------- Google maps ---------------------->

      <section class="map">
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAEF31zKFBqJJHviPVQ9ZPlSUCyZ5GGLNY&loading=async&libraries=maps&v=beta" defer></script>
        <gmp-map
          center="48.808948, 7.585029"
          zoom="15"
          map-id="DEMO_MAP_ID"
          style="height: 400px">
        </gmp-map>
      </section>

    </main>

    <!-- footer --> 
    <?php require_once(__DIR__ . "/../includes/footer.php"); ?>

    <script src="/assets/js/utilities.js"></script>
    <script>
      // Pass PHP config to JavaScript
      window.CAPTCHA_SITE_KEY = '<?php echo $captchaKeyClient; ?>';
    </script>
    <script src="/assets/js/contact-form.js"></script>
    <script src="/assets/js/global.js"></script>
    <!-- <script src="https://www.google.com/recaptcha/api.js?render=<?php echo $captchaKeyClient; ?>"></script>   -->
    <script src="https://www.google.com/recaptcha/enterprise.js?render=<?php echo $captchaKeyClient; ?>"></script>
  </body>
</html>
  