const form = document.querySelector("form");
const btn = document.querySelector(".validation-confirm");
const inputDateTime = form.querySelector('input[type="datetime-local"]')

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
                closeValidationPopUp();
              } else {
                validationPopUp("Erreur lors de l'envoi du message.", "error")
                closeValidationPopUp();
              }
            })
            .catch((error) => {
              validationPopUp('Erreur technique, veuillez réessayer.', "error")
              closeValidationPopUp();
              console.warn(error.message);
            });
             console.log(contact.dateTime);
            form.reset();
            setTimeout(() => fillDate(inputDateTime), 10);

            closeValidationPopUp();
        });
    });
  } 

  // Sinon, on envoie pas
  else {
    validationPopUp(errorMessage, "error")
    closeValidationPopUp();
  }
});

document.addEventListener("DOMContentLoaded", fillDate(inputDateTime));



