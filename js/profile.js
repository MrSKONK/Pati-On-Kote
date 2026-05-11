document.addEventListener('DOMContentLoaded', function() {
    // Récupérer les éléments du DOM
    const modal = document.getElementById('profileModal');
    const editBtn = document.querySelector('.edit-profile-button');
    const closeBtn = document.querySelector('.close');
    const cancelBtn = document.getElementById('cancel-edit');
    const form = document.getElementById('edit-profile-form');
    
    // Ouvrir le modal quand on clique sur le bouton d'édition
    if (editBtn) {
        editBtn.addEventListener('click', function() {
            modal.style.display = "block";
            document.body.style.overflow = "hidden"; // Empêcher le défilement
        });
    }
    
    // Fermer le modal quand on clique sur la croix
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            modal.style.display = "none";
            document.body.style.overflow = "auto"; // Réactiver le défilement
        });
    }
    
    // Fermer le modal quand on clique sur Annuler
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            modal.style.display = "none";
            document.body.style.overflow = "auto"; // Réactiver le défilement
            form.reset(); // Réinitialiser le formulaire
        });
    }
    
    // Fermer le modal quand on clique en dehors
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = "none";
            document.body.style.overflow = "auto"; // Réactiver le défilement
        }
    });
    
    // Validation du formulaire
    if (form) {
        form.addEventListener('submit', function(event) {
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            // Vérifier que les mots de passe correspondent
            if (newPassword !== '' && newPassword !== confirmPassword) {
                event.preventDefault();
                alert('Les mots de passe ne correspondent pas.');
            }
        });
    }
});