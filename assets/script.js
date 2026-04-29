// Validation du formulaire d'ajout et de modification
document.addEventListener("DOMContentLoaded", function() {
    let form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function(e) {
            let nom = document.querySelector("input[name='nom']").value.trim();
            let prenom = document.querySelector("input[name='prenom']").value.trim();

            if (nom === "" || prenom === "") {
                alert("Veuillez remplir tous les champs !");
                e.preventDefault(); // Empêche l'envoi du formulaire
            }
        });
    }
});
