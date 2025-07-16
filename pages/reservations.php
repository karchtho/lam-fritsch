<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Réservations – L'ami Fritsch</title>
    <meta name="description" content="Réservez votre table jusqu’à 15 personnes à l’Ami Fritsch et profitez d’un moment convivial autour de plats typiques alsaciens.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <link rel="icon" type="image/x-icon" href="/lami-fritsch/assets/icons/Favicon.svg">
    <link rel="stylesheet" href="/lami-fritsch/assets/css/styleguide.css">
    <link rel="stylesheet" href="/lami-fritsch/assets/css/globals.css">
    <link rel="stylesheet" href="/lami-fritsch/assets/css/reservations.css">
</head>

  <body>
    
<?php require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/header.php"); ?>

    <main>

      <h1>Réservations</h1>

      <section class="intro">
          <p>
            Pour votre réservation, merci d’utiliser le formulaire ci-dessous.
          </p>
          <p>
            Pour vos événements, ou groupe de plus de 15 personnes, 
            merci de vous diriger vers la page “groupe”.
          </p>
      </section>
      
      <section class="bas">
        <div class="carousel">
          <div class="carousel-track">
            <img src="/lami-fritsch/assets/img/tarte-abricots-800.webp" alt="Photo de tarte aux abricots">
            <img src="/lami-fritsch/assets/img/salade-pissenlit-800.webp" alt="Photo d'une salade de pissenlit">
            <img src="/lami-fritsch/assets/img/taglietelles-saumon-800.webp" alt="Photo de taglietelles aux saumon">
            <img src="/lami-fritsch/assets/img/tarte-abricots-800.webp" alt="Photo de tarte aux abricots" aria-hidden="true">
          </div>
        </div>

        <div class="plugin-placeholder">
            <div class="header">
              <h2>L'ami Fritsch</h2>
              <p class="condition">Afin de pouvoir satisfaire tout le monde, nous nous permettons, sans nouvelles de votre part, de redonner la table après 15 mn de retard. Merci de votre compréhension</p>
            </div>

            <!-- ce formulaire sert uniquement à montrer ce à quoi pourrait 
            ressembler le site avec un plug-in externe de réservation,
              il n'a pas vocation à être fonctionnel -->

            <form action="" class="formulaire">
              <label class="sr-only" for=""></label>
              <input type="text" placeholder="Nombre de couverts">
              <label  class="sr-only" for=""></label>
              <input type="date" value="2025-07-08">
              <label  class="sr-only" for=""></label>
              <input type="time" value="18:45">
              <input class="plugin-cta cta" type="submit" value="Réserver">
              <div class="info-plugin">
                <div class="dash"></div>
                <p class="plugin-info">Généré par “...”</p>
              </div>  
            </form>
          </div>
      </section>

      <section class="map">
        <!------------------------------------------- methode js ------------------------------------------->
        
          <!-- <script>
            (g=>{var h,a,k,p="The Google Maps JavaScript API",c="google",l="importLibrary",q="__ib__",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement("script"));e.set("libraries",[...r]+"");for(k in g)e.set(k.replace(/[A-Z]/g,t=>"_"+t[0].toLowerCase()),g[k]);e.set("callback",c+".maps."+q);a.src=`https://maps.${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+" could not load."));a.nonce=m.querySelector("script[nonce]")?.nonce||"";m.head.append(a)}));d[l]?console.warn(p+" only loads once. Ignoring:",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})({
              key: "YOUR_API_KEY",
              v: "weekly",
              // Use the 'v' parameter to indicate the version to use (weekly, beta, alpha, etc.).
              // Add other bootstrap parameters as needed, using camel case.
            });
          </script> -->
          <!-- <div id="map"></div> -->

        <!------------------------------------------- methode gmp-map ------------------------------------------->

      <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAEF31zKFBqJJHviPVQ9ZPlSUCyZ5GGLNY&loading=async&libraries=maps&v=beta" defer></script>
          <gmp-map
            center="48.808948, 7.585029"
            zoom="15"
            map-id="DEMO_MAP_ID"
            style="height: 400px">
          </gmp-map>
        </section>

    </main>   


    <!----------------- footer -------------------->  
    <?php require_once($_SERVER['DOCUMENT_ROOT'] . "/lami-fritsch/includes/footer.php"); ?> 

    <script src="/lami-fritsch/assets/js/global.js" defer></script>   
  </body>
</html>
  