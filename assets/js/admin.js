// je récupére les formulaires et les boutons
const formPdj = document.querySelector("#pdj-form");
const formSuggestions = document.querySelector("#suggestions-form")
let validationTimeout = null;

function handlePdjForm(e) {
    e.preventDefault();

    const jours = ["Mercredi", "Jeudi", "Vendredi"];
    const menusRemplis = [];
    const errors = [];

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
            console.log(formData);
            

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
    



    // Envoi des menus valides avec fetch ici (si tu veux)
    console.log("Menus valides :", menusRemplis);
}

function handleSuggestionsForm(e) {
    e.preventDefault();

    const suggestionRaw = document.getElementById("suggestion").value.trim();
    const suggestionPriceRaw = document.getElementById("suggestionPrice").value.trim();
    // let errormessage = ""

    console.log(suggestionRaw);
    console.log(suggestionPriceRaw);

    if ((!isValidName(suggestionRaw) || suggestionRaw === "")) {
        validationPopUp("Merci de remplir le champs 'plat'", "error");
        closeValidationPopUp();
        return
    } else if (suggestionPriceRaw == "") {
        validationPopUp("Merci d'ajouter un plat avec un prix", "error");
        closeValidationPopUp()
        return
    }
    
    validationPopUp("Rien à dire", "succes");
    closeValidationPopUp()
}


formPdj.addEventListener("submit", handlePdjForm);
formSuggestions.addEventListener("submit", handleSuggestionsForm)
