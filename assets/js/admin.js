// Récupération des formulaires, boutons et inputs
const formPdj = document.querySelector("#pdj-form");
const formSuggestions = document.querySelector("#suggestions-form");
const formCarte = document.getElementById("carte-form");
// const suggestionsFields = document.getElementById("suggestion-fields");
const suggestionInput = document.getElementById("suggestion");
const suggestionPriceInput = document.getElementById("suggestionPrice");
const cartePlatInput = document.getElementById("carte-plat");
const cartePriceInput = document.getElementById("cartePrice");
const carteDescriptionInput = document.getElementById("carteDescription");
// const carteDescriptionsName = document.querySelectorAll("input[name='carteDescriptions[]']")
const carteCategoryInput = document.getElementById("carteCategory");
const suggestionMiniBtnContainer = document.getElementById("suggestion-btn-container");
const carteMiniBtnContainer = document.getElementById("carte-btn-container")
const carteAddDescription = document.getElementById("add-description-btn");
const carteRemoveDescription = document.getElementById("remove-description-btn");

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

// Variables save endpoint 
const suggestionSaveEndpoint = "../ajax/admin_save_suggestions.php";
const carteSaveEndpoint = "../ajax/admin_save_carte.php";

// Variable pour retirer les erreur des inputs
const inputsToCheck = document.querySelectorAll(".check-error")

function handlePdjForm(e) {
    e.preventDefault();

    const jours = ["Mercredi", "Jeudi", "Vendredi"];
    let menusRemplis = [];
    let errors = [];



    for (const jour of jours) {
        const entreeIpunt = document.getElementById(`newStarter${jour}`)
        const platInput = document.getElementById(`newDish${jour}`)
        const entreeRaw = entreeIpunt?.value.trim() || "";
        const platRaw = platInput.value.trim() || "";

        let entreeValide = true;
        let platValide = true;

        if ((!isValidName(entreeRaw) && entreeRaw !== "") || entreeRaw.length > 50) {
            errors.push(`Entrée invalide pour ${jour}`);
            entreeIpunt.classList.add("input-error");
            entreeValide = false;
        }

        if ((!isValidName(platRaw) && platRaw !== "") || platRaw.length > 50) {
           errors.push(`Plat invalide pour ${jour}`);
           platInput.classList.add("input-error");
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
        validationPopUp(errors.join("\n"), "error", {
            option: true,
            timeout: 20000
        });
    } else {    
        if (menusRemplis.length === 0) {
            validationPopUp("Veuillez remplir au moins un menu complet (entrée + plat).", "error");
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
                } else {
                    validationPopUp("Erreur lors de l'enregegistrement des menus :" + data.message, "error")
                }
            })
            .catch(error => {
                console.error("Erreur fetch :", error);
                validationPopUp("Erreur réseau ou serveur lors de l’envoi", "error");
            })
            formPdj.reset();
        }}
}


// Event listener pour formulaires
formPdj.addEventListener("submit", handlePdjForm);
formSuggestions.addEventListener("submit", (e) => {
    handleForm(e, suggestionSaveEndpoint, suggestionInput, suggestionPriceInput)
});
formCarte.addEventListener("submit", (e) => {
    handleForm(e, carteSaveEndpoint, cartePlatInput, cartePriceInput, "input[name='carteDescriptions[]']", carteCategoryInput)
})

// Event listener pour inputs
suggestionInput.addEventListener("input", () => {
    fillInfoIfKnown(allSuggestions, suggestionInput, suggestionPriceInput);
    updateStateMiniBtn(suggestionInput, suggestionMiniBtnContainer, allSuggestions, suggToggleVisibilityEndpoint, formSuggestions);
})

cartePlatInput.addEventListener("input", () => {
    fillInfoIfKnown(allCarte,cartePlatInput, cartePriceInput, carteDescriptionInput, carteCategoryInput );
    updateStateMiniBtn(cartePlatInput, carteMiniBtnContainer, allCarte, carteToggleVisibilityEndpoint, formCarte);
    console.log(allCarte);
})

inputsToCheck.forEach(input => {
    input.addEventListener("input", () => {
        if (input.classList.contains("input-error") && input.value.trim() !== "") {
            input.classList.remove("input-error");
        }
    });
});

// Ajout de champs pour les descriptions
carteAddDescription.addEventListener("click", () => {
    addDescriptionInput(carteDescriptionInput);
});
carteRemoveDescription.addEventListener("click", () => {
    removeDescriptionInput(carteDescriptionInput);
});

// Chargement des fonctions globales au chargemetn du dom
window.addEventListener("DOMContentLoaded", () => {
    updateDataList(suggestionEndpoint, suggestionData, suggestionDataListId);
    updateDataList(carteEndpoint, carteData, carteDataListId);
})

