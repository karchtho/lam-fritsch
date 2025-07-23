// Récupération des formulaires et boutons
const formPdj = document.querySelector("#pdj-form");
const formSuggestions = document.querySelector("#suggestions-form");
// const suggestionsFields = document.getElementById("suggestion-fields");
const suggestionInput = document.getElementById("suggestion");
const cartePlatInput = document.getElementById("carte-plat");
const suggestionMiniBtnContainer = document.getElementById("suggestion-btn-container") ; 

// Initialisation des tableaux nécessaires
let allSuggestions = [];
let allCarte = [];
let validationTimeout = null;

// Variables pour updateDataLits

const suggestionEndpoint = "../ajax/admin_get_suggestions.php";
const suggestionData = data => {allSuggestions = data;};
const suggestionDataListId = "suggestions-list-datalist";
const carteEndpoint = "../ajax/admin_get_carte.php";
const carteData = data => {allCarte = data};
const carteDataListId = "carte-list-datalist";


function handlePdjForm(e) {
    e.preventDefault();

    const jours = ["Mercredi", "Jeudi", "Vendredi"];
    let menusRemplis = [];
    let errors = [];

    for (const jour of jours) {
        const entreeRaw = document.getElementById(`newStarter${jour}`)?.value.trim() || "";
        const platRaw = document.getElementById(`newDish${jour}`)?.value.trim() || "";

        let entreeValide = true;
        let platValide = true;

        if ((!isValidName(entreeRaw) && entreeRaw !== "") || entreeRaw.length > 50) {
            errors.push(`Entrée invalide pour ${jour}`);
            entreeValide = false;
        }

        if ((!isValidName(platRaw) && platRaw !== "") || platRaw.length > 50) {
           errors.push(`Plat invalide pour ${jour}`);
           platValide = false;
        }

        if (entreeRaw !== "" && platRaw !== "" && entreeValide && platValide) {
            menusRemplis.push({
                jour,
                entree: sanitizeInput(entreeRaw),
                plat: sanitizeInput(platRaw)
            });
        }
    }

    if (errors.length > 0) {
        validationPopUp(errors.join("\n"), "error");
        closeValidationPopUp();
    } else {    
        if (menusRemplis.length === 0) {
            validationPopUp("Veuillez remplir au moins un menu complet (entrée + plat).", "error");
            closeValidationPopUp();
        } else {

            const formData = new FormData();

            menusRemplis.forEach(menu => {
                formData.append(`entree_nouvelle[${menu.jour}]`, menu.entree);
                formData.append(`plat_nouveau[${menu.jour}]`, menu.plat);
            });            

            const joursValidés = menusRemplis.map(m => m.jour).join(", ");

            fetch("../ajax/admin_save_pdj.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    validationPopUp(`Menu du jour enregistré pour : ${joursValidés}`, "succes");
                    closeValidationPopUp()
                } else {
                    validationPopUp("Erreur lors de l'enregegistrement des menus :" + data.message, "error")
                    closeValidationPopUp()
                }
            })
            .catch(error => {
                console.error("Erreur fetch :", error);
                validationPopUp("Erreur réseau ou serveur lors de l’envoi", "error");
                closeValidationPopUp()
            })
            formPdj.reset();
        }}

    console.log("Menus valides :", menusRemplis);
}

function handleSuggestionsForm(e) {
    e.preventDefault();

    const suggestionRaw = document.getElementById("suggestion").value.trim();
    const suggestionPriceRaw = document.getElementById("suggestionPrice").value.trim();
    // let errormessage = ""

    console.log(suggestionRaw);
    console.log(suggestionPriceRaw);

    if (suggestionRaw === "") {
        validationPopUp("Merci de remplir le champs 'plat'", "error");
        closeValidationPopUp();
        return
    } else if (!isValidInput(suggestionRaw)){
        validationPopUp("Merci de remplir le champs 'plat' correctement", "error");
        closeValidationPopUp();
        return
    }
     else if (suggestionPriceRaw == "") {
        validationPopUp("Merci d'ajouter un plat avec un prix", "error");
        closeValidationPopUp()
        return
    } else if (!isValidPrice(suggestionPriceRaw)) {
        validationPopUp("Format de prix invalide", "error");
        closeValidationPopUp()
        return
    }
    
    validationPopUp("Rien à dire", "succes");
    closeValidationPopUp()
}


// const updateMiniBtn = document.createElement("button");
// updateMiniBtn.type = "button";
// updateMiniBtn.className = "mini-btn";
// updateMiniBtn.value = "modifier";
// updateMiniBtn.textContent = "✎";
// suggestionMiniBtnContainer.appendChild(updateMiniBtn);

// Event listener pour formulaires

formPdj.addEventListener("submit", handlePdjForm);
formSuggestions.addEventListener("submit", handleSuggestionsForm)

// Event listener pour inputs

suggestionInput.addEventListener("input", () => {
    fillPrixIfKnown("suggestion", "suggestionPrice", allSuggestions);
    updateStateMiniBtn(suggestionInput, suggestionMiniBtnContainer, allSuggestions);
})
cartePlatInput.addEventListener("input", () => {
    fillPrixIfKnown("carte-plat", "cartePrice", allCarte );
    updateMiniBtn("");
})

// Chargement des fonctions globales au chargemetn du dom

window.addEventListener("DOMContentLoaded", () => {
    updateDataList(suggestionEndpoint, suggestionData, suggestionDataListId);
    updateDataList(carteEndpoint, carteData, carteDataListId);
})

