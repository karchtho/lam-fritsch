// Fonction de nettoyage des entrées utilisateur pour éviter les attaques xss
function sanitizeInput(input) {
  return input.replace(/</g, "&lt;")
              .replace(/>/g, "&gt;")
              .replace(/["']/g, "")
              .replace(/&/g, "&amp;");
}

// Autorise uniquement lettres, espaces, tirets et apostrophes
function isValidName(name) {
  return /^[a-zA-ZÀ-ÿ '-,]+$/.test(name);
}

function isValidPhoneNumber(phone) {
  // Français
  const fr = /^(\+33|0)[1-9](?:[\s.-]?\d{2}){4}$/;
  // Allemand
  const de = /^(\+49|0049|0)[1-9][0-9\s.-]{3,14}$/;
  return fr.test(phone) || de.test(phone);
}

function isValidEmail (email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}


// Remplissage de date ou autre 

  // On cherche le champ de type "datetime-local" dans le formulaire
function fillDate(inputObject) {

    if (inputObject) {
        // On crée un objet Date pour avoir la date et l'heure actuelles
        const now = new Date();

        // On prépare chaque partie de la date (année, mois, jour, heure, minute)
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0'); // Mois commence à janvier = 0, hors, on veut afficher 01
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');

        // On assemble la date au format attendu par le champ (ex: 2025-05-28T14:30)
        const formatted = `${year}-${month}-${day}T${hours}:${minutes}`;

        // On met cette valeur dans le champ du formulaire
        inputObject.value = formatted;
    } 
 }


//  Reset de la modal de vérification formulaire

function resetValidationUi() {
  const validation = document.querySelector(".validation");
  const popUp = document.querySelector(".validation-card");
  validation.innerText = "";
  popUp.classList.remove("validation-error","validation-succes");
  document.body.classList.remove("no-scroll");
}

// Fonction de popUp de validation

function validationPopUp(message, state) {
  const validation = document.querySelector(".validation");
  const popUp = document.querySelector(".validation-card");

  validation.innerText = message;
  popUp.classList.remove("validation-success", "validation-error");
  popUp.classList.add(`validation-${state}`);
  document.body.classList.add("no-scroll");
}
  
function closeValidationPopUp() {
    const btn = document.querySelector(".validation-confirm");
    let validationTimeout = null;

    validationTimeout = setTimeout(resetValidationUi, 4000);

    btn.addEventListener("click", function () {
      if (validationTimeout) {
        clearTimeout(validationTimeout);
      }
      resetValidationUi();
    })
}