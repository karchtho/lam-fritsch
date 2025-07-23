// Fonction de nettoyage des entrées utilisateur pour éviter les attaques xss
function sanitizeInput(input) {
  return input.replace(/</g, "&lt;")
              .replace(/>/g, "&gt;")
              .replace(/["']/g, "")
              .replace(/&/g, "&amp;");
}

// Autorise uniquement lettres, espaces, tirets et apostrophes
function isValidName(name) {
  return /^[a-zA-ZÀ-ÿ '-]+$/.test(name);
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

function isValidInput (input) {
  return /^[a-zA-ZÀ-ÿ '-,]+$/.test(input);
}

function isValidPrice(price) {
  return /^\d{1,2}([.,]\d{1,2})?$/.test(price.trim());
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
    }; 
 };


//  Reset de la modal de vérification formulaire

function resetValidationUi() {
  const validation = document.querySelector(".validation");
  const popUp = document.querySelector(".validation-card");
  validation.innerText = "";
  popUp.classList.remove("validation-error","validation-succes");
  document.body.classList.remove("no-scroll");
};

// Fonction de popUp de validation

function validationPopUp(message, state) {
  const validation = document.querySelector(".validation");
  const popUp = document.querySelector(".validation-card");

  validation.innerText = message;
  popUp.classList.remove("validation-success", "validation-error");
  popUp.classList.add(`validation-${state}`);
  document.body.classList.add("no-scroll");
};
  
function closeValidationPopUp() {
    const btn = document.querySelector(".validation-confirm");
    let validationTimeout = null;

    validationTimeout = setTimeout(resetValidationUi, 4000);

    btn.addEventListener("click", function () {
      if (validationTimeout) {
        clearTimeout(validationTimeout);
      }
      resetValidationUi();
    });
};

// Fonction pour remplir les data list admin 

// async function populateDatalist(endpoint, datalistId) {
//   try {
//     const res = await fetch(endpoint);
//     if (!res.ok) throw new Error("Erreur de récupération");

//     const data = await res.json();
//     const datalist = document.getElementById(datalistId);
//     datalist.innerHTML = "";
//     data.forEach(item => {
//       const option = document.createElement("option");
//       option.value = item;
//       datalist.appendChild(option);
//     });
//   } catch (e) {
//     console.warn("Datalist error:", e);
//   }
// }

// Récupère les infos depuis la base de données, pour les plats 
// ou les suggestions en fonction des arguments et balance les 
// donées dasn le champs global

function getData(endpoint, onDataReady) {
  fetch(endpoint)
    .then(response => response.json())
    .then (json => {
      if (!json.success) {
        console.warn("Erreur serveur : ", json.message);
        if (json.debug) console.warn("Détail : ", json.debug);
      }      
      if (typeof onDataReady === "function") {
        onDataReady(json.data);
      }

    })
    .catch (err => {
      console.error("Erreur réseau ou JSON :", err);
    });
};
// Rempli la liste avec les infos récupérées pas populate datalist.
// Utilisable uniquement ici dans la fonction précédente ou avec les tableau
// allCarte ou suggestions.

function renderDataList(data, datalistId) {
  const datalist = document.getElementById(datalistId);
  if(!datalist) {
    console.warn("Datalist non trouvée");
    return
  }
  datalist.innerHTML = "";

  data.forEach(elem => {
    const option = document.createElement("option");
    option.value = elem.nom;
    option.textContent = `${elem.nom}`
    datalist.appendChild(option)
  });
};

// Mise à jour des datalist avec les deux fonctions précédentes

function updateDataList(endpoint, onDataReady, datalistId) {
  getData(endpoint, (data) =>{
    if (typeof onDataReady === "function") onDataReady(data);
    renderDataList(data, datalistId);
  });
};

// Affiche les prix associé à l'input, si il existe. 
// items corresponds aux tableau allCarte et suggestion 
// accessibles dans le champs global 

function fillPrixIfKnown(inputId, inputPriceId, data) {  
  const itemInput = document.getElementById(inputId);
  const itemPriceInput = document.getElementById(inputPriceId);
  const found = data.find(s => s.nom === itemInput.value);
  if (found) {
    itemPriceInput.value = parseFloat(found.prix).toFixed(2);
  }
  if (itemInput.value === "") {
    itemPriceInput.value = ""
  }
};

function updateStateMiniBtn(input, container, data) {
  container.innerHTML = "";

  const found = data.find(s => s.nom === input.value);
  if (!found) {
    console.warn("Erreur lors de la récupération de la visibilité"); //à enlever en prod
    return
  }

  const stateMiniBtn = document.createElement("button");
  stateMiniBtn.type = "button";
  stateMiniBtn.className = "mini-btn";
  if (found.visible) {
    stateMiniBtn.value = "masquer";
    stateMiniBtn.textContent = "🚫"
  } else {
    stateMiniBtn.value = "afficher";
    stateMiniBtn.textContent= "👁";
  }
  suggestionMiniBtnContainer.appendChild(stateMiniBtn);
}