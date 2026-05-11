//Carrousel
const track = document.getElementById('carouselTrack');
const prevButton = document.getElementById('prev-wish');
const nextButton = document.getElementById('next-wish');

let scrollAmount = 0;

prevButton.addEventListener('click', () => {
    track.scrollBy({ left: -220, behavior: 'smooth' });
});

nextButton.addEventListener('click', () => {
    track.scrollBy({ left: 220, behavior: 'smooth' });
});

// Liste de souhaits
document.addEventListener('DOMContentLoaded', function() {
    const track = document.getElementById('carouselTrack');
    const prevButton = document.getElementById('prev-wish');
    const nextButton = document.getElementById('next-wish');
    
    if (prevButton && nextButton && track) {
        prevButton.addEventListener('click', () => {
            track.scrollBy({ left: -220, behavior: 'smooth' });
        });
        
        nextButton.addEventListener('click', () => {
            track.scrollBy({ left: 220, behavior: 'smooth' });
        });
    }
});



// Script pour afficher le menu utilisateur connecté
document.addEventListener('DOMContentLoaded', function() {
    // Si l'utilisateur est connecté, afficher son menu et masquer les boutons invités
    const userName = document.getElementById('user_nom').textContent.trim();
    if (userName) {
        document.getElementById('user-menu').classList.remove('hidden');
        document.getElementById('guest-buttons').classList.add('hidden');
    }
});
