document.addEventListener('DOMContentLoaded', function() {
    // Sélectionner tous les boutons "j'aime"
    const likeButtons = document.querySelectorAll('.btn-like');
    
    likeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Vérification directe de la variable globale définie dans voyages.php
            if (!userLoggedIn) {
                alert('Veuillez vous connecter pour aimer cette destination');
                window.location.href = 'connexion.html';
                return;
            }
            
            const tripItem = this.closest('.trip-item');
            const destinationId = tripItem.dataset.id;
            const isLiked = this.classList.contains('liked');
            
            // Déterminer l'action (like ou unlike)
            const action = isLiked ? 'unlike' : 'like';
            
            // Envoyer la requête AJAX
            const formData = new FormData();
            formData.append('id_destination', destinationId);
            formData.append('action', action);
            
            fetch('like.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour l'interface
                    if (data.action === 'liked') {
                        this.classList.add('liked');
                        const icon = this.querySelector('i');
                        icon.classList.remove('bx-heart');
                        icon.classList.add('bxs-heart');
                    } else {
                        this.classList.remove('liked');
                        const icon = this.querySelector('i');
                        icon.classList.remove('bxs-heart');
                        icon.classList.add('bx-heart');
                    }
                } else {
                    // Gérer l'erreur
                    if (data.message === 'Utilisateur non connecté') {
                        alert('Veuillez vous connecter pour aimer cette destination');
                        window.location.href = 'connexion.html';
                    } else {
                        alert('Une erreur est survenue: ' + data.message);
                    }
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de la communication avec le serveur');
            });
        });
    });
});
