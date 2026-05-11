document.addEventListener('DOMContentLoaded', function() {
    // Récupérer les éléments du DOM
    const calendarGrid = document.getElementById('calendar-grid');
    const currentMonthElement = document.getElementById('current-month');
    // Utilisation des IDs plutôt que des classes pour les boutons de navigation
    const prevMonthButton = document.getElementById('prev-month'); 
    const nextMonthButton = document.getElementById('next-month');
    const eventDetails = document.getElementById('event-details');
    const eventContent = document.getElementById('event-content');
    
    // Conversion du PHP JSON pour JavaScript
    let calendarEvents = [];
    
    // Vérifier si la variable existe (elle devrait être définie dans le HTML)
    if (typeof window.calendarEvents !== 'undefined') {
        calendarEvents = window.calendarEvents;
    }
    
    // Date actuelle
    let currentDate = new Date();
    let currentMonth = currentDate.getMonth();
    let currentYear = currentDate.getFullYear();
    
    // Noms des mois en français
    const monthNames = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 
                         'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    
    // Jours de la semaine en français
    const dayNames = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
    
    // Fonction pour générer le calendrier
    function generateCalendar(month, year) {
        // Mise à jour du titre du mois
        currentMonthElement.textContent = monthNames[month] + ' ' + year;
        
        // Vider la grille
        calendarGrid.innerHTML = '';
        
        // Ajouter les en-têtes des jours
        dayNames.forEach(day => {
            const dayHeader = document.createElement('div');
            dayHeader.className = 'calendar-day-header';
            dayHeader.textContent = day;
            calendarGrid.appendChild(dayHeader);
        });
        
        // Obtenir le premier jour du mois
        let firstDay = new Date(year, month, 1);
        
        // Ajuster pour commencer par lundi (1) au lieu de dimanche (0)
        let startingDay = firstDay.getDay();
        startingDay = startingDay === 0 ? 7 : startingDay;
        
        // Obtenir le nombre de jours dans le mois
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        // Obtenir le nombre de jours dans le mois précédent
        const daysInPrevMonth = new Date(year, month, 0).getDate();
        
        // Jours du mois précédent
        for (let i = startingDay - 1; i > 0; i--) {
            const day = document.createElement('div');
            day.className = 'calendar-day other-month';
            day.textContent = daysInPrevMonth - i + 1;
            calendarGrid.appendChild(day);
        }
        
        // Jours du mois actuel
        for (let i = 1; i <= daysInMonth; i++) {
            const day = document.createElement('div');
            day.className = 'calendar-day';
            day.textContent = i;
            
            // Vérifier si ce jour a des événements
            const currentDate = new Date(year, month, i);
            const eventsForDay = calendarEvents.filter(event => {
                const startDate = new Date(event.start);
                const endDate = new Date(event.end);
                return currentDate >= startDate && currentDate <= endDate;
            });
            
            if (eventsForDay.length > 0) {
                day.classList.add('highlighted');
                
                // Ajouter un indicateur d'événement
                const eventIndicator = document.createElement('div');
                eventIndicator.className = 'event-indicator';
                day.appendChild(eventIndicator);
                
                // Ajouter un gestionnaire d'événements pour afficher les détails
                day.addEventListener('click', function() {
                    showEventDetails(eventsForDay, currentDate);
                });
            }
            
            calendarGrid.appendChild(day);
        }
        
        // Jours du mois suivant pour compléter la grille
        const totalDaysDisplayed = calendarGrid.children.length;
        const remainingDays = 42 - totalDaysDisplayed; // 6 semaines de 7 jours
        
        for (let i = 1; i <= remainingDays; i++) {
            const day = document.createElement('div');
            day.className = 'calendar-day other-month';
            day.textContent = i;
            calendarGrid.appendChild(day);
        }
    }
    
    // Fonction pour afficher les détails d'un événement
    function showEventDetails(events, date) {
        eventContent.innerHTML = '';
        
        events.forEach(event => {
            const eventElement = document.createElement('div');
            eventElement.className = 'event-item';
            
            const dateStart = new Date(event.start);
            const dateEnd = new Date(event.end);
            
            const formattedStart = dateStart.toLocaleDateString('fr-FR', { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
            
            const formattedEnd = dateEnd.toLocaleDateString('fr-FR', { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
            
            eventElement.innerHTML = `
                <h5>${event.title}</h5>
                <p><strong>Destination:</strong> ${event.pays}</p>
                <p><strong>Référence:</strong> ${event.reference}</p>
                <p><strong>Période:</strong> Du ${formattedStart} au ${formattedEnd}</p>
                ${event.image ? `<img src="image_bdd/${event.image}" alt="${event.title}" class="event-image">` : ''}
            `;
            
            eventContent.appendChild(eventElement);
        });
        
        eventDetails.style.display = 'block';
    }
    
    // Initialiser le calendrier
    generateCalendar(currentMonth, currentYear);
    
    // Gestionnaires d'événements pour la navigation
    if (prevMonthButton) {
        prevMonthButton.addEventListener('click', function() {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            generateCalendar(currentMonth, currentYear);
        });
    }
    
    if (nextMonthButton) {
        nextMonthButton.addEventListener('click', function() {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            generateCalendar(currentMonth, currentYear);
        });
    }
});