document.addEventListener('DOMContentLoaded', function() {
    const apiKey = 'eaf47167b6968661d72581c8e7ed7461'; 
    const searchBtn = document.getElementById('search-btn');
    const cityInput = document.getElementById('city-input');
    const errorMessage = document.getElementById('error-message');
    
    // Fonction pour formater la date
    function formatDate(date) {
        const options = { weekday: 'long', day: 'numeric', month: 'long' };
        return date.toLocaleDateString('fr-FR', options);
    }
    
    // Fonction pour mettre à jour l'interface
    function updateUI(data) {
        document.getElementById('location').textContent = `${data.name}, ${data.sys.country}`;
        document.getElementById('date').textContent = formatDate(new Date());
        document.getElementById('temperature').textContent = `${Math.round(data.main.temp)}°C`;
        document.getElementById('description').textContent = data.weather[0].description;
        document.getElementById('humidity').textContent = `${data.main.humidity}%`;
        document.getElementById('wind').textContent = `${Math.round(data.wind.speed * 3.6)} km/h`;
        document.getElementById('pressure').textContent = `${data.main.pressure} hPa`;
        
        const iconCode = data.weather[0].icon;
        document.getElementById('weather-icon').src = `https://openweathermap.org/img/wn/${iconCode}@2x.png`;
        
        errorMessage.textContent = '';
    }
    
    // Fonction pour récupérer les données météo
    async function fetchWeather(city) {
        try {
            const response = await fetch(
                `https://api.openweathermap.org/data/2.5/weather?q=${city}&units=metric&lang=fr&appid=${apiKey}`
            );
            
            if (!response.ok) {
                throw new Error('Ville non trouvée');
            }
            
            const data = await response.json();
            updateUI(data);
        } catch (error) {
            errorMessage.textContent = error.message;
        }
    }
    
    // Événement de clic sur le bouton de recherche
    searchBtn.addEventListener('click', function() {
        const city = cityInput.value.trim();
        if (city) {
            fetchWeather(city);
        }
    });
    
    // Événement pour la touche Entrée
    cityInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const city = cityInput.value.trim();
            if (city) {
                fetchWeather(city);
            }
        }
    });
    
    // Charger les données météo par défaut (Paris)
    fetchWeather('Paris');
});