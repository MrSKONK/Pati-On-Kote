// Taux de taxe (simulé)
const taxRate = 0.15;

// Prix par personne (simulé)
const adultPrice = 1.0; // multiplicateur du prix de base
const childPrice = 0.5; // 50% du prix adulte

// Variable globale pour stocker le code promo appliqué
let appliedPromoCode = null;

// Fonction pour calculer le nombre de jours entre deux dates
function calculateDaysBetween(startDate, endDate) 
{
    const start = new Date(startDate);
    const end = new Date(endDate);
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
}

// Fonction pour formater le prix
function formatPrice(price) {
    return price.toFixed(2) + ' €';
}

// Mise à jour du récapitulatif
function updateSummary() 
{
    const destination = document.getElementById('desti').value;
    const destinationText = destination ? document.getElementById('desti').options[document.getElementById('desti').selectedIndex].text : "--";
    const departureDate = document.getElementById('departure-date').value;
    const returnDate = document.getElementById('return-date').value;
    const adults = parseInt(document.getElementById('adults').value) || 0;
    const children = parseInt(document.getElementById('children').value) || 0;
    const fullName = document.getElementById('full-name').value;
    const lastName = document.getElementById('last-name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const phoneCode = document.querySelector('.phone-code').value;
    
    // Mise à jour du récapitulatif
    document.getElementById('summary-destination').textContent = destinationText;
    
    if (departureDate && returnDate) {
        const formattedDeparture = new Date(departureDate).toLocaleDateString('fr-FR');
        const formattedReturn = new Date(returnDate).toLocaleDateString('fr-FR');
        document.getElementById('summary-dates').textContent = `${formattedDeparture} → ${formattedReturn}`;
        
        // Calculer et afficher la durée
        const duration = calculateDaysBetween(departureDate, returnDate);
        document.getElementById('summary-duration').textContent = duration > 1 ? `${duration} jours` : `${duration} jour`;
    } else {
        document.getElementById('summary-dates').textContent = "--";
        document.getElementById('summary-duration').textContent = "--";
    }
    
    // Afficher les informations des voyageurs
    const totalTravelers = adults + children;
    let travelersText = '';
    
    if (adults > 0) {
        travelersText += `${adults} adulte${adults > 1 ? 's' : ''}`;
    }
    if (children > 0) {
        if (adults > 0) travelersText += ', ';
        travelersText += `${children} enfant${children > 1 ? 's' : ''}`;
    }
    
    if (fullName) {
        travelersText += ` (${fullName})`;
    }
    
    document.getElementById('summary-travelers').textContent = travelersText || "--";
    
    // Afficher les coordonnées
    document.getElementById('summary-email').textContent = email || "--";
    document.getElementById('summary-phone').textContent = phone ? `${phoneCode} ${phone}` : "--";
    
    // Calculer et afficher le prix
    if (destination && departureDate && returnDate && adults > 0) {
        const basePrice = basePrices[destination] || 0;
        
        // Prix total des adultes et enfants
        const adultsTotalPrice = basePrice * adults * adultPrice;
        const childrenTotalPrice = basePrice * children * childPrice;
        
        const subtotal = adultsTotalPrice + childrenTotalPrice;
        const taxes = subtotal * taxRate;
        let total = subtotal + taxes;
        
        // Afficher les prix de base
        document.getElementById('summary-price').textContent = formatPrice(subtotal);
        document.getElementById('summary-taxes').textContent = formatPrice(taxes);
        
        // Appliquer code promo si valide
        if (appliedPromoCode && promoCodes[appliedPromoCode]) {
            const discountRate = promoCodes[appliedPromoCode];
            const discount = total * discountRate;
            const oldTotal = total;
            total -= discount;
            
            // Afficher les informations de réduction
            document.getElementById('summary-total').classList.add('discounted');
            document.getElementById('summary-total').innerHTML = `
                <div style="display: flex; flex-direction: column; align-items: flex-end;">
                    <span class="old-price">${formatPrice(oldTotal)}</span> 
                    <span class="new-price">${formatPrice(total)}</span>
                    <div class="discount-info">
                        <i class='bx bxs-discount'></i> 
                        Économie: ${formatPrice(discount)} (-${(discountRate * 100).toFixed(0)}%)
                    </div>
                </div>
            `;
        } else {
            document.getElementById('summary-total').classList.remove('discounted');
            document.getElementById('summary-total').textContent = formatPrice(total);
        }
    } else {
        document.getElementById('summary-price').textContent = "--";
        document.getElementById('summary-taxes').textContent = "--";
        document.getElementById('summary-total').textContent = "--";
    }
}

// Vérifier que la date de retour est après la date de départ
function validateDates() {
    const departureDate = document.getElementById('departure-date').value;
    const returnDate = document.getElementById('return-date').value;
    
    if (departureDate && returnDate) {
        const departure = new Date(departureDate);
        const returnD = new Date(returnDate);
        
        if (returnD <= departure) {
            alert("⚠️ La date de retour doit être ultérieure à la date de départ.");
            document.getElementById('return-date').value = '';
            return false;
        }
    }
    return true;
}

// Fonction pour appliquer le code promo
function applyPromoCode() {
    const promoCode = document.getElementById('code-promo').value.trim().toUpperCase();
    const promoContainer = document.querySelector('.code-promo');
    
    if (!promoCode) {
        alert("⚠️ Veuillez entrer un code promo.");
        return;
    }
    
    if (promoCodes[promoCode]) {
        appliedPromoCode = promoCode;
        promoContainer.classList.add('applied');
        
        // Animation de succès
        setTimeout(() => {
            promoContainer.classList.remove('applied');
        }, 1000);
        
        // Message de succès avec animation
        const successMsg = document.createElement('div');
        successMsg.innerHTML = `
            <div style="background: rgba(255, 215, 0, 0.9); color: #333; padding: 15px; border-radius: 10px; margin: 10px 0; text-align: center; font-weight: 600; animation: slideIn 0.5s ease;">
                <i class='bx bxs-check-circle' style='color: #2d3748; font-size: 1.2rem;'></i>
                Code promo "${promoCode}" appliqué avec succès !
            </div>
        `;
        
        const existingMsg = promoContainer.querySelector('.success-message');
        if (existingMsg) existingMsg.remove();
        
        successMsg.className = 'success-message';
        promoContainer.appendChild(successMsg);
        
        // Désactiver le bouton et le champ
        document.getElementById('code-promo').disabled = true;
        document.getElementById('apply-promo').disabled = true;
        document.getElementById('apply-promo').textContent = '✓ Appliqué';
        document.getElementById('apply-promo').style.background = '#48bb78';
        
        updateSummary();
    } else {
        appliedPromoCode = null;
        alert("❌ Ce code promo n'est pas valide ou a expiré.");
        document.getElementById('code-promo').value = '';
        updateSummary();
    }
}

// Fonction pour valider le formulaire avant soumission
function validateForm(event) {
    const destination = document.getElementById('desti').value;
    const departureDate = document.getElementById('departure-date').value;
    const returnDate = document.getElementById('return-date').value;
    const fullName = document.getElementById('full-name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    
    // Validation des champs obligatoires
    if (!destination || !departureDate || !returnDate || !fullName || !email || !phone) {
        event.preventDefault();
        alert("⚠️ Veuillez remplir tous les champs obligatoires.");
        return false;
    }
    
    // Validation des dates
    if (!validateDates()) {
        event.preventDefault();
        return false;
    }
    
    // Validation de l'email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        event.preventDefault();
        alert("⚠️ Veuillez entrer une adresse email valide.");
        return false;
    }
    
    // Validation du téléphone
    const phoneRegex = /^[0-9]{6,15}$/;
    if (!phoneRegex.test(phone.replace(/\s/g, ''))) {
        event.preventDefault();
        alert("⚠️ Veuillez entrer un numéro de téléphone valide.");
        return false;
    }
    
    // Validation des voyageurs supplémentaires
    const adults = parseInt(document.getElementById('adults').value) || 0;
    const children = parseInt(document.getElementById('children').value) || 0;
    const totalTravelers = adults + children;
    
    for (let i = 2; i <= totalTravelers; i++) {
        const firstName = document.getElementById(`traveler_firstname_${i}`);
        const travelerLastName = document.getElementById(`traveler_lastname_${i}`);
        
        if (firstName && travelerLastName) {
            if (!firstName.value || !travelerLastName.value) {
                event.preventDefault();
                alert(`⚠️ Veuillez remplir les informations du voyageur ${i}.`);
                return false;
            }
        }
    }
    
    // Ajouter le code promo au formulaire si appliqué
    if (appliedPromoCode) {
        const promoInput = document.getElementById('hidden-code-promo');
        if (promoInput) {
            promoInput.value = appliedPromoCode;
        }
    }
    
    return true;
}

// Initialisation des événements
document.addEventListener('DOMContentLoaded', function() {
    console.log('✓ Initialisation des événements de réservation...');
    
    // Ajouter les écouteurs d'événements aux champs du formulaire
    const formElements = [
        'desti', 'departure-date', 'return-date', 'adults', 'children',
        'full-name', 'email', 'phone'
    ];
    
    formElements.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', function() {
                console.log(`→ Changement détecté sur ${id}`);
                updateSummary();
            });
            element.addEventListener('input', function() {
                updateSummary();
            });
            if (id === 'return-date' || id === 'departure-date') {
                element.addEventListener('change', validateDates);
            }
        } else {
            console.warn(`⚠ Élément ${id} non trouvé`);
        }
    });
    
    // Écouteur pour le sélecteur de code téléphonique
    const phoneCodeElement = document.querySelector('.phone-code');
    if (phoneCodeElement) {
        phoneCodeElement.addEventListener('change', updateSummary);
    }
    
    // Écouteur pour le code promo
    const applyPromoBtn = document.getElementById('apply-promo');
    if (applyPromoBtn) {
        applyPromoBtn.addEventListener('click', applyPromoCode);
    }
    
    // Permettre d'appliquer le code avec la touche Entrée
    const promoInput = document.getElementById('code-promo');
    if (promoInput) {
        promoInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyPromoCode();
            }
        });
        
        // Convertir en majuscules automatiquement
        promoInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    }
    
    // Écouteur pour le formulaire avant soumission
    const bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', validateForm);
    }
    
    // Initialisation du récapitulatif
    updateSummary();
    
    console.log('✓ Initialisation terminée !');
});
