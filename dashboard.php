<?php
session_start();
include_once("con_bdd.php");

// Vérification de la connexion utilisateur
if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

// Stockage du nom d'utilisateur dans une variable
$user_nom = $_SESSION["user_nom"];

// Requête pour afficher les destinations les mieux notées(validé)
$sql = "SELECT destination.*, images.img, AVG(avis.note) as note, COUNT(avis.id_avis) as nombre_avis 
            FROM destination 
            JOIN avis ON avis.id_destination = destination.id_destination 
            JOIN images ON images.id_destination = destination.id_destination 
            GROUP BY destination.id_destination 
            ORDER BY note DESC LIMIT 5";
$result = $conn->query($sql);

$destinationprisees = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $destinationprisees[] = $row;
    }
}

// Requête pour afficher les destinations favorites de l'utilisateur(validé)
$sql = "SELECT d.*, 
           (SELECT img FROM images i WHERE i.id_destination = d.id_destination LIMIT 1) AS img
        FROM likes l
        JOIN destination d ON l.id_destination = d.id_destination 
        WHERE l.id_utilisateur = ? AND l.a_like = 1";

$voyages_likes = [];
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $voyages_likes[] = $row;
    }

    $stmt->close();
}

// Correction pour les réservations en attente
$stmt = $conn->prepare("SELECT reservations.*, destination.nom as destination_nom FROM reservations 
                        JOIN utilisateur ON utilisateur.email = reservations.email 
                        JOIN destination ON destination.id_destination = reservations.id_destination 
                        WHERE utilisateur.id_utilisateur = ? AND statut_reservation = 'en_attente' 
                        ORDER BY date_creation DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

$pending_reservations = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pending_reservations[] = $row;
    }
}
$stmt->close();


// Récupérer les réservations payées pour l'utilisateur connecté(validé)
$stmt = $conn->prepare("SELECT v.*, 
           r.reference AS id_reservation,
           r.reference,
           r.statut_reservation,
           d.nom AS destination_nom, 
           d.pays AS destination_pays,
           ad.code_aeroport AS aeroport_depart_code,
           ad.location_aeroport AS aeroport_depart_location,
           aa.code_aeroport AS aeroport_arrivee_code,
           aa.location_aeroport AS aeroport_arrivee_location,
           ad_dest.nom AS ville_depart,
           ad_dest.pays AS pays_depart,
           d.nom AS ville_arrivee,
           (SELECT img FROM images WHERE id_destination = v.id_destination LIMIT 1) AS destination_img
    FROM voyage v
    JOIN utilisateur u ON u.id_utilisateur = ?
    JOIN destination d ON d.id_destination = v.id_destination
    JOIN aeroport ad ON ad.id_aeroport = v.id_aeroport_depart
    JOIN aeroport aa ON aa.id_aeroport = v.id_aeroport_arrivee
    JOIN destination ad_dest ON ad_dest.id_destination = ad.id_destination
    JOIN reservations r ON r.email = u.email AND r.id_destination = v.id_destination
    WHERE r.statut_reservation = 'confirmée'
    ORDER BY v.date_depart ASC");


$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$paid_reservations = $stmt->get_result();

// Tableau pour stocker les événements du calendrier
$calendar_events = [];
$has_upcoming_flight = false;
$next_flight = null;

if ($paid_reservations->num_rows > 0) {
    $now = new DateTime();

    while ($reservation = $paid_reservations->fetch_assoc()) {
        // Stocker les données pour le calendrier
        $calendar_events[] = [
            'id' => $reservation['id_reservation'],
            'title' => $reservation['destination_nom'],
            'start' => $reservation['date_depart'],
            'end' => $reservation['date_retour'],
            'image' => $reservation['destination_img'],
            'reference' => $reservation['reference'],
            'pays' => $reservation['destination_pays']
        ];

        // Vérifier si c'est un vol futur
        $depart_date = new DateTime($reservation['date_depart']);

        // Si c'est un vol futur et qu'on n'a pas encore trouvé de vol ou
        // si c'est plus proche que celui qu'on a déjà trouvé
        if ($depart_date > $now && (!$has_upcoming_flight || ($next_flight && $depart_date < new DateTime($next_flight['date_depart'])))) {
            $has_upcoming_flight = true;
            $next_flight = $reservation;
        }
    }
}

// Convertir en JSON pour utilisation dans JavaScript
$calendar_events_json = json_encode($calendar_events);

// Préparer les données pour la payment card
$flight_card_html = '';
$show_payment_button = false;

if ($has_upcoming_flight) {
    $flight_departure = new DateTime($next_flight['date_depart']);
    $now = new DateTime();
    $interval = $now->diff($flight_departure);

    // Préparer les données pour JS
    $flight_data = [
        'departure_date' => $next_flight['date_depart'],
        'departure_code' => $next_flight['aeroport_depart_code'],
        'departure_city' => $next_flight['ville_depart'],
        'departure_country' => $next_flight['pays_depart'],
        'arrival_code' => $next_flight['aeroport_arrivee_code'],
        'arrival_city' => $next_flight['ville_arrivee'],
        'arrival_country' => $next_flight['destination_pays'],
        'reference' => $next_flight['reference'],
        'status' => $next_flight['statut_reservation']
    ];

    $flight_data_json = json_encode($flight_data);

    // Déterminer si on doit afficher le bouton de paiement
    $show_payment_button = ($next_flight['statut_reservation'] !== 'confirmée');
} else {
    // Pas de vol à venir, afficher un message
    $flight_card_html = '<div class="no-flight">Aucun vol à venir. <a href="voyages.php">Explorer les voyages</a></div>';
    $flight_data_json = json_encode(null);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pati On Koté - Mon Espace Client</title>
    <link rel="icon" type="image/png" href="./assets/Logo Pati on koté.png">
    <link rel="stylesheet" href="./css/index.css">
    <link rel="stylesheet" href="./css/dashboard.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script src="./js/index.js"></script>
    <script src="./js/dashboard.js"></script>
    <script src="./js/meteo.js"></script>
    <script src="./js/calendar.js"></script>
    <script src="./js/profile.js"></script>

    <!-- Inclusion du script pour le calendrier -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Récupérer les événements du PHP
            let calendarEvents = <?= $calendar_events_json ?>;

            // Date actuelle
            let currentDate = new Date();
            let currentMonth = currentDate.getMonth();
            let currentYear = currentDate.getFullYear();

            // Éléments du DOM
            const calendarGrid = document.getElementById('calendar-grid');
            const currentMonthElement = document.getElementById('current-month');
            const prevMonthButton = document.getElementById('prev-month');
            const nextMonthButton = document.getElementById('next-month');
            const eventDetails = document.getElementById('event-details');
            const eventContent = document.getElementById('event-content');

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
                        day.addEventListener('click', function () {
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
            prevMonthButton.addEventListener('click', function () {
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                generateCalendar(currentMonth, currentYear);
            });

            nextMonthButton.addEventListener('click', function () {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                generateCalendar(currentMonth, currentYear);
            });

            // Code pour le compte à rebours et les informations de vol
            const flightData = <?= $flight_data_json ?>;
            const countdownElement = document.getElementById('countdown');
            const airportCodeElements = document.querySelectorAll('.airport-code');
            const airportLocationElements = document.querySelectorAll('.airport-location');
            const paymentButton = document.querySelector('.payment-button');
            const paymentCardElement = document.querySelector('.payment-card');

            // Fonction pour mettre à jour le compte à rebours
            function updateCountdown() {
                if (!flightData) {
                    if (countdownElement) countdownElement.textContent = "Aucun vol à venir";
                    return;
                }

                const now = new Date();
                const departureDate = new Date(flightData.departure_date);

                // Si la date de départ est passée
                if (departureDate <= now) {
                    if (countdownElement) countdownElement.textContent = "Vol parti";
                    return;
                }

                // Calculer la différence en millisecondes
                const difference = departureDate - now;

                // Convertir en jours, heures, minutes, secondes
                const days = Math.floor(difference / (1000 * 60 * 60 * 24));
                const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((difference % (1000 * 60)) / 1000);

                // Mettre à jour l'élément du compte à rebours
                if (countdownElement) {
                    countdownElement.textContent = `${days}j ${hours}h ${minutes}m ${seconds}s`;
                }
            }

            // Initialiser les informations de vol
            function initFlightInfo() {
                if (!flightData) {
                    if (paymentCardElement) {
                        paymentCardElement.querySelector('.payment-header h3').textContent = "Aucun vol à venir";
                        paymentCardElement.querySelector('.flight-info').style.display = "none";
                        if (paymentButton) paymentButton.style.display = "none";
                    }
                    return;
                }

                // Mettre à jour les codes d'aéroport
                if (airportCodeElements && airportCodeElements.length >= 2) {
                    airportCodeElements[0].textContent = flightData.departure_code;
                    airportCodeElements[1].textContent = flightData.arrival_code;
                }

                // Mettre à jour les emplacements d'aéroport
                if (airportLocationElements && airportLocationElements.length >= 2) {
                    airportLocationElements[0].textContent = `${flightData.departure_city}, ${flightData.departure_country}`;
                    airportLocationElements[1].textContent = `${flightData.arrival_city}, ${flightData.arrival_country}`;
                }

                // Gérer le bouton de paiement
                if (paymentButton) {
                    if (flightData.status === 'confirmée') {
                        paymentButton.style.display = "none";
                    } else {
                        paymentButton.style.display = "block";
                        paymentButton.onclick = function () {
                            window.location.href = `complete_purchase.php?reference=${flightData.reference}`;
                        };
                    }
                }
            }

            // Initialiser le compte à rebours et le mettre à jour toutes les secondes
            updateCountdown();
            setInterval(updateCountdown, 1000);

            // Initialiser les informations de vol
            initFlightInfo();
        });
    </script>

</head>

<body>

    <div class="main-container">
        <header>
            <a href="#" class="logo"><img src="./assets/Logo Pati on koté.png" alt="Logo"></a>
            <nav>
                <ul>
                    <li><a href="index.php"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                    <li><a href="voyages.php"><i class='bx bxs-plane-alt'></i> <strong>Nos Voyages</strong></a></li>
                    <li><a href="reservation.php"><i class='bx bxs-calendar'></i> <strong>Réservation</strong></a></li>
                    <li><a href="contact.html"><i class='bx bxs-chat'></i> <strong>Contact</strong></a></li>
                </ul>
            </nav>

            <div class="authentification">
                <!-- Boutons visibles uniquement si l'utilisateur N'EST PAS connecté -->
                <div id="guest-buttons">
                    <a href="inscription.html" class="btn-register"><i class='bx bx-user-plus'></i> S'inscrire</a>
                    <a href="connexion.php" class="btn-login"><i class='bx bx-log-in'></i> Se connecter</a>
                </div>

                <!-- Menu utilisateur (caché par défaut) -->
                <div id="user-menu" class="hidden">
                    <span id="user_nom"><?= htmlspecialchars($user_nom) ?></span>
                    <div class="dropdown">
                        <button class="btn-drop"><i class='bx bx-chevron-down'></i></button>
                        <div class="dropdown-content">
                            <a href="dashboard.php"><i class='bx bx-user'></i> Espace Client</a>
                            <a href="deconnexion.php"><i class='bx bx-log-out'></i> Déconnexion</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section class="dashboard">

            <!-- Messages d'alerte pour l'édition du profil -->
            <?php if (isset($_GET['update']) && $_GET['update'] === 'success'): ?>
                <div class="alert success">
                    <i class='bx bx-check-circle'></i> Votre profil a été mis à jour avec succès.
                </div>
            <?php elseif (isset($_GET['update']) && $_GET['update'] === 'error'): ?>
                <div class="alert error">
                    <?php if (isset($_SESSION['update_errors']) && !empty($_SESSION['update_errors'])): ?>
                        <ul>
                            <?php foreach ($_SESSION['update_errors'] as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php unset($_SESSION['update_errors']); ?>
                    <?php else: ?>
                        <i class='bx bx-error-circle'></i> Une erreur est survenue lors de la mise à jour du profil.
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="section-title">
                <h1>Kont Aw</h1>
            </div>

            <div class="section-description">
                <p>Bienvenue dans votre espace client ! Ici, vous pouvez gérer vos réservations, consulter vos
                    informations personnelles et bien plus encore.</p>
                <p>Pour toute question ou assistance, n'hésitez pas à nous contacter.</p>
            </div>

            <div class="content-container">
                <div class="left-panel">
                    <section class="weather">
                        <div class="weather-widget">
                            <div class="search-container">
                                <input type="text" id="city-input" placeholder="Entrez une ville...">
                                <button id="search-btn">Rechercher</button>
                            </div>
                            <div id="error-message" class="error"></div>

                            <div id="weather-data">
                                <div class="location" id="location">Paris, FR</div>
                                <div class="date" id="date">Lundi 1 Janvier</div>
                                <img class="weather-icon" id="weather-icon"
                                    src="https://openweathermap.org/img/wn/01d@2x.png" alt="Weather Icon">
                                <div class="temperature" id="temperature">20°C</div>
                                <div class="description" id="description">Ensoleillé</div>

                                <div class="details">
                                    <div class="detail-item">
                                        <span>Humidité</span>
                                        <span id="humidity">65%</span>
                                    </div>
                                    <div class="detail-item">
                                        <span>Vent</span>
                                        <span id="wind">10 km/h</span>
                                    </div>
                                    <div class="detail-item">
                                        <span>Pression</span>
                                        <span id="pressure">1012 hPa</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="application">
                        <div class="app-section-title">
                            <h2>Applications</h2>
                        </div>

                        <div class="card apps-grid">

                            <div class="app-item">
                                <a href="https://wwws.airfrance.gp" class="app-icon">
                                    <span><i class='bx bxs-plane-alt'>
                                            <p class="icon-name">Vols</p>
                                        </i></span>
                                </a>
                            </div>

                            <div class="app-item">
                                <a href="https://www.tripadvisor.com" class="app-icon">
                                    <span><i class='bx bx-hotel'>
                                            <p class="icon-name">Hôtels</p>
                                        </i></span>
                                </a>
                            </div>

                            <div class="app-item">
                                <a href="https://www.sixt.fr" class="app-icon">
                                    <span><i class='bx bx-car'>
                                            <p class="icon-name">Locations</p>
                                        </i></span>
                                </a>
                            </div>

                            <div class="app-item">
                                <a href="#" class="app-icon">
                                    <span><i class='bx bx-dumbbell'>
                                            <p class="icon-name">Activités</p>
                                        </i></span>

                                </a>
                            </div>

                            <div class="app-item">
                                <a href="https://www.google.com/maps/@16.1496297,-61.39705,10z?hl=fr&entry=ttu&g_ep=EgoyMDI1MDQwOC4wIKXMDSoASAFQAw%3D%3D"
                                    class="app-icon">
                                    <span><i class='bx bx-map-alt'>
                                            <p class="icon-name">Carte</p>
                                        </i></span> </a>
                            </div>
                        </div>
                    </section>

                    <section class="best-spots">
                        <div class="best-spots-section-title">
                            <h2>Nos voyages les mieux notés</h2>
                        </div>
                        <div class="spot-section">
                            <div class="spot-grid">
                                <div class="wrapper-content">
                                    <?php $i = 1; ?>
                                    <?php foreach ($destinationprisees as $destination): ?>
                                        <input type="radio" name="slide" id="slide<?= $i ?>" <?= $i === 1 ? 'checked' : '' ?>>
                                        <label for="slide<?= $i ?>" class="card-slide">
                                            <div class="row">
                                                <div class="spot-card">
                                                    <img src="image_bdd/<?= htmlspecialchars($destination['img'] ?? '') ?>"
                                                        alt="<?= htmlspecialchars($destination['nom'] ?? 'Destination') ?>"
                                                        class="spot-image">
                                                    <div class="spot-info">
                                                        <div class="spot-name">
                                                            <?= htmlspecialchars($destination['nom'] ?? 'Destination sans nom') ?>
                                                        </div>
                                                        <div class="spot-location"><i
                                                                class="bx bx-map"></i><?= htmlspecialchars($destination['pays'] ?? 'Lieu inconnu') ?>
                                                        </div>
                                                        <div class="spot-rating">
                                                            <span class="rating-star"><i class="bx bxs-star"></i></span>
                                                            <span>
                                                                <?= number_format($destination['note'] ?? 0, 1) ?>
                                                                <?php if (isset($destination['nombre_avis'])): ?>
                                                                    (<?= intval($destination['nombre_avis']) ?>)
                                                                <?php endif; ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </label>
                                        <?php $i++; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="right-panel">
                    <div class="profile-card">
                        <div class="profile-info">
                            <?php if (isset($_SESSION["user_image"]) && !empty($_SESSION["user_image"])): ?>
                                <img src="images/profiles/<?= htmlspecialchars($_SESSION["user_image"]) ?>"
                                    alt="Photo de profil" class="profile-image">
                            <?php else: ?>
                                <img src="./assets/pp.jpg" alt="Photo de profil par défaut" class="profile-image">
                            <?php endif; ?>
                            <div class="profile-details">
                                <h2>
                                    <?= htmlspecialchars($user_nom) ?>
                                </h2>
                                <?php if (isset($_SESSION["user_email"])): ?>
                                    <p><?= htmlspecialchars($_SESSION["user_email"]) ?></p>
                                <?php endif; ?>
                            </div>
                            <button class="edit-profile-button">Éditer profil</button>
                        </div>
                    </div>

                    <!-- Modal pour l'édition du profil -->
                    <div id="profileModal" class="modal">
                        <div class="modal-content">
                            <span class="close">&times;</span>
                            <h2>Modifier mon profil</h2>

                            <form id="edit-profile-form" method="post" action="update_profile.php"
                                enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="profile-name">Nom</label>
                                    <input type="text" id="profile-name" name="nom"
                                        value="<?= htmlspecialchars($user_nom) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="profile-email">Email</label>
                                    <input type="email" id="profile-email" name="email"
                                        value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="profile-tel">Téléphone</label>
                                    <input type="tel" id="profile-tel" name="telephone"
                                        value="<?= htmlspecialchars($_SESSION['user_tel'] ?? '') ?>">
                                </div>

                                <div class="form-group">
                                    <label for="profile-image">Photo de profil</label>
                                    <input type="file" id="profile-image" name="profile_image" accept="image/*">
                                    <small>Formats acceptés: JPG, PNG. Max 2MB</small>
                                </div>

                                <div class="form-group">
                                    <label for="current-password">Mot de passe actuel (obligatoire pour confirmer les
                                        modifications)</label>
                                    <input type="password" id="current-password" name="current_password" required>
                                </div>

                                <div class="form-group">
                                    <label for="new-password">Nouveau mot de passe (laissez vide pour ne pas
                                        changer)</label>
                                    <input type="password" id="new-password" name="new_password">
                                </div>

                                <div class="form-group">
                                    <label for="confirm-password">Confirmer le nouveau mot de passe</label>
                                    <input type="password" id="confirm-password" name="confirm_password">
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-save">Enregistrer les modifications</button>
                                    <button type="button" class="btn-cancel-form" id="cancel-edit">Annuler</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <section class="calendrier">
                        <div class="calendar-card">
                            <div class="calendar-header">
                                <h3 id="current-month">Mai 2025</h3>
                                <div class="calendar-nav">
                                    <button id="prev-month" class="calendar-nav-button-prev"><i
                                            class="bx bx-chevron-left"></i></button>
                                    <button id="next-month" class="calendar-nav-button-next"><i
                                            class="bx bx-chevron-right"></i></button>
                                </div>
                            </div>

                            <div class="calendar-grid" id="calendar-grid"></div>

                            <div class="event-details" id="event-details" style="display: none;">
                                <h4>Détails du voyage</h4>
                                <div id="event-content"></div>
                            </div>
                        </div>
                    </section>

                    <section class="reservations-en-attente">
                        <div class="pending-card">
                            <div class="pending-header">
                                <h2>Réservations en attente</h2>
                            </div>

                            <div class="pending-list">
                                <?php if (count($pending_reservations) > 0): ?>
                                    <?php foreach ($pending_reservations as $reservation): ?>
                                        <div class="pending-item">
                                            <div class="pending-info">
                                                <h3><?= htmlspecialchars($reservation['destination_nom']) ?></h3>
                                                <div class="reservation-dates">
                                                    <p><i class='bx bx-calendar'></i> Départ:
                                                        <?= date('d/m/Y', strtotime($reservation['date_depart'])) ?>
                                                    </p>
                                                    <p><i class='bx bx-calendar-check'></i> Retour:
                                                        <?= date('d/m/Y', strtotime($reservation['date_retour'])) ?>
                                                    </p>
                                                </div>
                                                <div class="reservation-details">
                                                    <p><i class='bx bx-user'></i>
                                                        <?= htmlspecialchars($reservation['nb_adultes']) ?> adulte(s),
                                                        <?= htmlspecialchars($reservation['nb_enfants']) ?> enfant(s)
                                                    </p>
                                                    <p><i class='bx bx-money'></i> Prix total:
                                                        <?= htmlspecialchars($reservation['prix_total']) ?> €
                                                    </p>
                                                    <p><i class='bx bx-time'></i> En attente depuis:
                                                        <?= date('d/m/Y', strtotime($reservation['date_creation'])) ?>
                                                    </p>
                                                    <p><i class='bx bx-info-circle'></i> Référence:
                                                        <?= htmlspecialchars($reservation['reference']) ?>
                                                    </p>
                                                </div>
                                                <div class="reservation-actions">
                                                    <a href="complete_purchase.php?reference=<?= htmlspecialchars($reservation['reference']) ?>"
                                                        class="btn-payment">Finaliser le paiement</a>
                                                    <a href="cancel_reservation.php?reference=<?= htmlspecialchars($reservation['reference']) ?>"
                                                        class="btn-cancel"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">Annuler</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="no-pending">
                                        <p>Vous n'avez aucune réservation en attente</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>

                    <section class="travel-details">
                        <div class="payment-card">
                            <div class="payment-header">
                                <h3>Temps restant avant votre vol</h3>
                                <span class="countdown" id="countdown">Chargement...</span>
                            </div>

                            <div class="flight-info">
                                <div class="airport">
                                    <div class="airport-code">---</div>
                                    <div class="airport-location">Chargement...</div>
                                </div>
                                <div class="flight-icon"><i class='bx bxs-plane-alt'></i></div>
                                <div class="airport">
                                    <div class="airport-code">---</div>
                                    <div class="airport-location">Chargement...</div>
                                </div>
                            </div>

                            <button class="payment-button">Procéder au paiement</button>
                        </div>
                    </section>

                    <section class="favori">
                        <div class="wishlist-card">
                            <div class="wishlist-header">
                                <h2>Liste de souhaits</h2>
                                <div class="wishlist-nav">
                                    <!-- Navigation Buttons -->
                                    <button id="prev-wish" class="carousel-nav-button-prev"><i
                                            class="bx bx-chevron-left"></i></button>
                                    <button id="next-wish" class="carousel-nav-button-next"><i
                                            class="bx bx-chevron-right"></i></button>
                                </div>
                                <!-- Indicators -->
                                <div class="carousel-indicators" id="carouselIndicators"></div>
                            </div>

                            <div class="wishlist-grid">
                                <div class="carousel-container ">
                                    <div class="multi-carousel-track" id="carouselTrack">
                                        <?php if (count($voyages_likes) > 0): ?>
                                            <?php foreach ($voyages_likes as $voyage): ?>
                                                <div class="carousel-item">
                                                    <img src="image_bdd/<?= htmlspecialchars($voyage['img']) ?>"
                                                        alt="<?= htmlspecialchars($voyage['nom']) ?>" class="wishlist-image">
                                                    <h3><?= htmlspecialchars($voyage['destination_nom']) ?>
                                                        (<?= htmlspecialchars($voyage['pays']) ?>)</h3>
                                                    <p>Départ : <?= htmlspecialchars($voyage['date_depart']) ?> ➔ Retour :
                                                        <?= htmlspecialchars($voyage['date_retour']) ?>
                                                    </p>
                                                    <p>Prix : <?= htmlspecialchars($voyage['prix']) ?> €</p>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <p class="no-favorite">Vous n'avez aucun voyage en favori pour le moment...</p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </section>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3><i class='bx bxs-plane-alt'></i> À propos</h3>
                <p>Pati On Koté est votre compagnon de voyage idéal, dédié à rendre vos escapades plus simples,
                    accessibles et inoubliables.</p>
                <p>Que vous rêviez d'une aventure exotique, d'un city trip ou d'une évasion détente, nous vous
                    accompagnons à chaque étape pour une expérience sans souci.</p>
            </div>

            <div class="footer-section">
                <h3><i class='bx bxs-map'></i> Nos services</h3>
                <ul>
                    <li><a href="#">Réservation de vols et d'hébergements</a></li>
                    <li><a href="#">Organisation de circuits et excursions</a></li>
                    <li><a href="#">Conseils et accompagnement voyage</a></li>
                    <li><a href="#">Assistance et support 24/7</a></li>
                    <li><a href="#">Offres exclusives et bons plans</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3><i class='bx bxs-chat'></i> Contact</h3>
                <p><i class='bx bxs-envelope'></i> contact@pationkoté.com</p>
                <p><i class='bx bxs-phone'></i> +33 6 XX XX XX XX</p>
                <p><i class='bx bx-world'></i> Disponible partout dans le monde !</p>

                <div class="logos-sociaux">
                    <a href="https://www.instagram.com" aria-label="Instagram"><i class='bx bxl-instagram-alt'></i></a>
                    <a href="https://www.facebook.com" aria-label="Facebook"><i class='bx bxl-facebook'></i></a>
                    <a href="https://www.twitter.com" aria-label="Twitter"><i class='bx bxl-twitter'></i></a>
                </div>
            </div>
        </div>

        <div class="copyright">
            &copy; 2025 Pati On Koté. Tous droits réservés.
        </div>
    </footer>

    <!-- Script pour masquer le loader et afficher le contenu -->
    <script>
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('loader').style.display = 'none';
            }, 2000);
        });

        // Afficher le menu utilisateur s'il est connecté
        document.addEventListener('DOMContentLoaded', function () {
            const guestButtons = document.getElementById('guest-buttons');
            const userMenu = document.getElementById('user-menu');

            // Si l'utilisateur est connecté (user_nom est défini)
            if (userMenu && "<?= $user_nom ?>") {
                guestButtons.classList.add('hidden');
                userMenu.classList.remove('hidden');
            }
        });
    </script>
</body>

</html>