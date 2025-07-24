// Récupération des formulaires, boutons et inputs
const formPdj = document.querySelector("#pdj-form");
const formSuggestions = document.querySelector("#suggestions-form");
// const suggestionsFields = document.getElementById("suggestion-fields");
const suggestionInput = document.getElementById("suggestion");
const suggestionPriceInput = document.getElementById("suggestionPrice")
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

// Variables pour les mini boutons
const suggToggleVisibilityEndpoint = "../ajax/admin_toggle_suggestion_visibility.php";
const carteToggleVisibilityEndpoint = "../ajax/admin_toggle_carte_visibility.php";

// Variables upadte endpoint 
const suggestionSaveEndpoint = "../ajax/admin_save_suggestions.php";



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
        // closeValidationPopUp();
    } else {    
        if (menusRemplis.length === 0) {
            validationPopUp("Veuillez remplir au moins un menu complet (entrée + plat).", "error");
            // closeValidationPopUp();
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
                    // closeValidationPopUp()
                } else {
                    validationPopUp("Erreur lors de l'enregegistrement des menus :" + data.message, "error")
                    // closeValidationPopUp()
                }
            })
            .catch(error => {
                console.error("Erreur fetch :", error);
                validationPopUp("Erreur réseau ou serveur lors de l’envoi", "error");
                // closeValidationPopUp()
            })
            formPdj.reset();
        }}
}

function handleForm(e, endpointSave, platInputId, priceInputId) {
    e.preventDefault();

    const platInput = platInputId.value.trim();
    const priceInput = priceInputId.value.trim();

    console.log(platInput);
    
    if (platInput === "") {
        validationPopUp("Merci de remplir le champs 'plat'", "error");
        return
    } else if (!isValidInput(platInput)){
        validationPopUp("Merci de remplir le champs 'plat' correctement", "error");
        return
    }
     else if (priceInput == "") {
        validationPopUp("Merci d'ajouter un plat avec un prix", "error");
        return
    } else if (!isValidPrice(priceInput)) {
        validationPopUp("Format de prix invalide", "error");
        return
    } 

    else { 
        fetch(endpointSave, {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body : JSON.stringify({
                suggestion: sanitizeInput(platInput),
                prix: sanitizeInput(priceInput)
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                validationPopUp(data.message, "succes");
            } else {
                validationPopUp(data.message, "error");
            }
        })
        .catch(error => {
            validationPopUp("Erreur réseau : " + error.message, "error");
        });
        // closeValidationPopUp();
    
    }
    

}

// Event listener pour formulaires

formPdj.addEventListener("submit", handlePdjForm);
formSuggestions.addEventListener("submit", (e) => {
    handleForm(e, suggestionSaveEndpoint, suggestionInput, suggestionPriceInput)
})

// Event listener pour inputs

suggestionInput.addEventListener("input", () => {
    fillPrixIfKnown("suggestion", "suggestionPrice", allSuggestions);
    updateStateMiniBtn(suggestionInput, suggestionMiniBtnContainer, allSuggestions, suggToggleVisibilityEndpoint, formSuggestions);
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

