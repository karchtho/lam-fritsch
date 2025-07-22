const form = document.querySelector("form");
const validation = document.querySelector(".validation");
const popUp = document.querySelector(".validation-card");
const btn = document.querySelector(".validation-confirm");
const inputDate = form.querySelector('input[type="datetime-local"]')

let validationTimeout = null

form.addEventListener('submit', function (e) {
  e.preventDefault();

  // On récupère les valeurs brutes
  const lastNameRaw = form.lastName.value.trim();
  const firstNameRaw = form.firstName.value.trim();
  const emailRaw = form.email.value.trim();
  const phoneNumberRaw = form.phoneNumber.value.trim();
  const dateTimeRaw = form.dateTime.value.trim();
  const groupSizeRaw = form.groupSize.value.trim();
  const eventTypeRaw = form.eventType.value.trim();
  const messageRaw = form.message.value.trim();
  const subscribeNews = form.subscribeNews.checked;

  const groupSize = parseInt(groupSizeRaw, 10);

  let errorMessage = "";

  // Validation des champs sur la donnée brute
  if (lastNameRaw === "" || !isValidName(lastNameRaw) || lastNameRaw.length > 50) {
    errorMessage = "Veuillez entrer un nom valide (lettres, espaces, tirets, apostrophes).";
  }
  else if (firstNameRaw === "" || !isValidName(firstNameRaw) || firstNameRaw.length > 50) {
    errorMessage = "Veuillez entrer un prénom valide (lettres, espaces, tirets, apostrophes).";
  }
  else if (!isValidEmail(emailRaw) || emailRaw.length > 100) {
    errorMessage = "Veuillez entrer une adresse e-mail valide.";
  }
  else if (phoneNumberRaw === "" || !isValidPhoneNumber(phoneNumberRaw)) {
    errorMessage = "Veuillez entrer un numéro de téléphone valide.";
  }
  else if (isNaN(groupSize) || groupSize < 16 || groupSize > 100) {
    errorMessage = "Le nombre de convives doit être compris entre 16 et 100.";
  }
  else if (messageRaw.length > 1000) {
    errorMessage = "Votre message est trop long.";
  }

  // Si pas d'erreur, on envoie
  if (errorMessage === "") {
    console.log(dateTimeRaw);
    
    grecaptcha.ready(function () {
      grecaptcha.execute('6Lc7PIkrAAAAAKYvjeIdLRy4b-naNQm2JCXxNRAX', { action: 'contact' })
        .then(function (token) {
          const contact = {
            recaptchaToken: token,
            lastName: sanitizeInput(lastNameRaw),
            firstName: sanitizeInput(firstNameRaw),
            email: sanitizeInput(emailRaw),
            phoneNumber: sanitizeInput(phoneNumberRaw),
            dateTime: dateTimeRaw,
            eventType: sanitizeInput(eventTypeRaw),
            message: sanitizeInput(messageRaw),
            check: subscribeNews
          };

            fetch("../ajax/contact_save.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify(contact)
            })
              .then(res =>{
                if (!res.ok) {
                  throw new Error("Erreur serveur :" + res.statusText);
                }
                return res.json()} )
              .then(response => {
                if (response.success) {
                  validationPopUp("Formulaire envoyé, merci !", "succes")
                } else {
                  validationPopUp("Erreur lors de l'envoi du message.", "error")
                }
              })
              .catch((error) => {
                validationPopUp(`Erreur technique, veuillez réessayer. ${error}`, "error")
                console.warn(error);
              });
             console.log(contact.dateTime);
              
            form.reset();
            setTimeout(() => fillDate(inputDate), 10);

            // Reset timout si présent
            if (validationTimeout) {
              clearTimeout(validationTimeout);
            }
            // Initialisation du timeout
            validationTimeout = setTimeout(resetValidationUi, 4000);
        });
    });
  } 

  // Sinon, on envoie pas
  else {
    validationPopUp(errorMessage, "error")
    // Reset timout si présent
    if (validationTimeout) {
      clearTimeout(validationTimeout);
    }
    // Initialisation du timeout
    validationTimeout = setTimeout(resetValidationUi, 4000);
  }
});



// Bouton pour fermer la fenêtre de message d'information et réinitialiser le timeout

btn.addEventListener("click", function(){
    validation.innerText = "";
    popUp.classList.remove("validation-error");
    popUp.classList.remove("validation-succes");
    document.body.classList.remove("no-scroll")

    if (validationTimeout) {
        clearTimeout(validationTimeout);
    }
});


// Affichage de la date d'aujourd'hui dans le formulaire
// Quand la page est chargée...

document.addEventListener("DOMContentLoaded", fillDate(inputDate));



