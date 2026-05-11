<?php
// Démarrage de la session
session_start();

// Inclusion de la connexion à la base de données
include_once("con_bdd.php");

// Initialisation des variables pour éviter les erreurs
$id_desti = $departure_date = $return_date = $full_name = $email = $phone = "";
$destination_name = "";

// Pré-remplir avec les données de session si l'utilisateur est connecté
if (isset($_SESSION['user_id'])) {
    $full_name = $_SESSION['user_nom'] ?? "";
    $email = $_SESSION['user_email'] ?? "";
    $phone = $_SESSION['user_num_tel'] ?? "";

    // Récupérer le prénom depuis la base de données si nécessaire
    if (!isset($_SESSION['user_prenom'])) {
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT nom FROM utilisateur WHERE id_utilisateur = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $first_name = $row['prenom'] ?? "";
        }
    } else {
        $first_name = $_SESSION['user_prenom'];
    }
}

// Vérification de la soumission du formulaire
if (isset($_POST['send'])) {
    if (!empty($_POST['desti'])) {
        $id_desti = $_POST['desti'];

        // Récupérer le nom de la destination avec prepared statement
        $stmt = $conn->prepare("SELECT nom FROM destination WHERE id_destination = ?");
        $stmt->bind_param("s", $id_desti);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $destination_name = $row['nom'];
        }
    }

    $departure_date = $_POST['departure_date'] ?? "";
    $return_date = $_POST['return_date'] ?? "";
    $full_name = $_POST['full_name'] ?? "";
    $email = $_POST['email'] ?? "";
    $phone = $_POST['phone'] ?? "";

}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="./assets/Logo Pati on koté.png">
    <title>Pati on koté - Réservation</title>

    <!-- Tes CSS existants -->
    <link rel="stylesheet" href="./css/index.css">
    <link rel="stylesheet" href="./css/reservation.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="./css/loading.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Tes scripts PHP → JS pour les prix et codes promo -->
    <script>
        const basePrices = {
            <?php
            if (isset($conn)) {
                $stmt = $conn->prepare("SELECT id_destination, prix FROM voyage");
                $stmt->execute();
                $result = $stmt->get_result();
                $prices = [];
                while ($row = $result->fetch_assoc()) {
                    $prices[] = "'" . $row['id_destination'] . "': " . $row['prix'];
                }
                if (!empty($prices)) {
                    echo implode(", ", $prices);
                }
            }
            ?>
        };
    </script>
    <script>
        const promoCodes = {
            <?php
            if (isset($conn)) {
                $today = date('Y-m-d');
                $stmt = $conn->prepare("SELECT code, reduction FROM codes_promo 
                                  WHERE est_actif = 1 
                                    AND date_debut <= ? 
                                    AND date_fin   >= ?");
                $stmt->bind_param("ss", $today, $today);
                $stmt->execute();
                $result = $stmt->get_result();
                $codes = [];
                while ($row = $result->fetch_assoc()) {
                    $reduction_decimal = $row['reduction'] / 100;
                    $codes[] = "'" . $row['code'] . "': " . $reduction_decimal;
                }
                if (!empty($codes)) {
                    echo implode(", ", $codes);
                }
            }
            ?>
        };
    </script>

    <!-- Scripts externes -->
    <script src="./js/index.js"></script>
    <script src="./js/reservation.js"></script>
</head>

<body>
    <!-- Loader -->
    <div class="loader-container" id="loader">
        <img src="./assets/logo2.gif" alt="Chargement…" class="globe">
        <div class="loading-text">Chargement</div>
    </div>

    <div class="main-container" id="main-content">
        <header>
            <a href="#" class="logo"><img src="./assets/Logo Pati on koté.png" alt="Logo"></a>
            <nav>
                <ul>
                    <li><a href="index.php"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                    <li><a href="voyages.php"><i class='bx bxs-plane-alt'></i> <strong>Nos Voyages</strong></a></li>
                    <li><a href="reservation.php" id="here"><i class='bx bxs-calendar'></i>
                            <strong>Réservation</strong></a></li>
                    <li><a href="contact.html"><i class='bx bxs-chat'></i> <strong>Contact</strong></a></li>
                </ul>
            </nav>

            <div class="authentification">
                <!-- Boutons visibles uniquement si l'utilisateur N'EST PAS connecté -->
                <div id="guest-buttons">
                    <a href="inscription.html" class="btn-register"><i class='bx bx-user-plus'></i> S'inscrire</a>
                    <a href="connexion.html" class="btn-login"><i class='bx bx-log-in'></i> Se connecter</a>
                </div>

                <!-- Menu utilisateur (caché par défaut) -->
                <div id="user-menu" class="hidden">
                    <span id="user_nom"></span>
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

        <div class="content">
            <!-- Formulaire de réservation -->
            <div class="register-form">
                <section class="register">
                    <div class="section-title">
                        <h1>Pran plas aw</h1>
                    </div>

                    <form id="booking-form" action="purchase.php" method="POST">
                        <div class="form-group">
                            <label for="desti">Destination<i class='bx bxs-map'></i></label>
                            <select name="desti" id="desti">
                                <option value="">-- Sélectionnez une destination --</option>
                                <?php
                                if (isset($conn)) {
                                    $req = mysqli_query($conn, "SELECT * FROM destination");
                                    while ($row = mysqli_fetch_assoc($req)) {
                                        $selected = ($row['id_destination'] == $id_desti) ? 'selected' : '';
                                        echo '<option value="' . $row['id_destination'] . '" ' . $selected . '>' . htmlspecialchars($row['nom']) . '</option>';
                                    }
                                } else {
                                    echo '<option value="">Problème de connexion</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="departure-date">Date de départ <i class='bx bxs-plane-take-off'></i></label>
                            <div class="date-input-wrapper">
                                <input type="date" id="departure-date" name="departure_date" required
                                    min="<?php echo date('Y-m-d'); ?>"
                                    value="<?php echo htmlspecialchars($departure_date); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="return-date">Date de retour <i class='bx bxs-plane-land'></i></label>
                            <div class="date-input-wrapper">
                                <input type="date" id="return-date" name="return_date" required
                                    min="<?php echo date('Y-m-d'); ?>"
                                    value="<?php echo htmlspecialchars($return_date); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="NbVoyageurs">Nombre de voyageurs</label>
                            <div class="traveler-count">
                                <div>
                                    <label for="adults">Adultes <i class='bx bx-male-female'></i></label>
                                    <select id="adults" name="adults" required>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="children">Enfants <i class='bx bx-child'></i> (0-12 ans)</label>
                                    <select id="children" name="children">
                                        <option value="0">0</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Conteneur pour les champs dynamiques des voyageurs supplémentaires -->
                        <div id="additional-travelers-container"></div>

                        <div class="form-group">
                            <label for="full-name">Nom complet<i class='bx bxs-user'></i></label>
                            <input type="text" id="full-name" name="full_name" required
                                value="<?php echo htmlspecialchars($full_name); ?>">
                        </div>

                        <div class="form-group">
                            <label for="email">Email <i class='bx bxs-envelope'></i></label>
                            <input type="email" id="email" name="email" required
                                value="<?php echo htmlspecialchars($email); ?>">
                        </div>

                        <div class="form-group">
                            <label for="phone">Téléphone <i class='bx bxs-phone'></i></label>
                            <div class="phone-container">
                                <select class="phone-code" name="phone_code">
                                    <option value="+590">+590</option>
                                    <option value="+33">+33</option>
                                    <option value="+1">+1</option>
                                </select>
                                <input type="tel" id="phone" name="phone" required
                                    value="<?php echo htmlspecialchars($phone); ?>">
                            </div>
                        </div>

                        <input type="hidden" name="code_promo" id="hidden-code-promo" value="">
                        <button type="submit" name="send" class="btn-next">
                            <i class='bx bx-right-arrow-alt'></i>
                            <strong>Continuer vers le paiement</strong>
                        </button>
                    </form>
                </section>
            </div>

            <!-- Récapitulatif -->
            <div class="summary">
                <section class="summary-section">
                    <h2>Récapitulatif de votre réservation</h2>
                    <div id="booking-summary">
                        <div class="summary-item">
                            <span>Destination</span>
                            <span
                                id="summary-destination"><?php echo !empty($destination_name) ? htmlspecialchars($destination_name) : '--'; ?></span>
                        </div>

                        <div class="summary-item">
                            <span>Dates</span>
                            <span id="summary-dates">
                                <?php echo !empty($departure_date) && !empty($return_date) ? htmlspecialchars($departure_date . " → " . $return_date) : '--'; ?>
                            </span>
                        </div>

                        <div class="summary-item">
                            <span>Durée</span>
                            <span id="summary-duration">--</span>
                        </div>

                        <div class="summary-item">
                            <span>Voyageurs</span>
                            <span id="summary-travelers">--</span>
                        </div>

                        <div class="summary-item">
                            <span>Email</span>
                            <span
                                id="summary-email"><?php echo !empty($email) ? htmlspecialchars($email) : '--'; ?></span>
                        </div>

                        <div class="summary-item">
                            <span>Téléphone</span>
                            <span
                                id="summary-phone"><?php echo !empty($phone) ? htmlspecialchars($phone) : '--'; ?></span>
                        </div>

                        <div class="summary-item">
                            <span>Prix de base <i class='bx bx-euro'></i></span>
                            <span id="summary-price">--</span>
                        </div>

                        <div class="summary-item">
                            <span>Taxes et frais</span>
                            <span id="summary-taxes">--</span>
                        </div>

                        <div class="code-promo">
                            <input type="text" placeholder="Code promo" id="code-promo">
                            <button id="apply-promo" class="btn-promo">Appliquer</button>
                        </div>

                        <div class="summary-item total">
                            <span>Total</span>
                            <span id="summary-total">--</span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3><i class='bx bxs-plane-alt'></i> À propos</h3>
                <p>Pati On Koté est votre compagnon de voyage idéal, dédié à rendre vos escapades plus simples,
                    accessibles et inoubliables.</p>
                <p>Que vous rêviez d’une aventure exotique, d’un city trip ou d’une évasion détente, nous vous
                    accompagnons à chaque étape pour une expérience sans souci.</p>
            </div>

            <div class="footer-section">
                <h3><i class='bx bxs-map'></i> Nos services</h3>
                <ul>
                    <li><a href="#">Réservation de vols et d’hébergements</a></li>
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
    </script>

    <!-- Script pour générer dynamiquement les champs des voyageurs supplémentaires -->
    <script>
        // Fonction pour ouvrir le calendrier de date (avec fallback pour les anciens navigateurs)
        function openDatePicker(inputId) {
            const input = document.getElementById(inputId);
            if (input) {
                try {
                    // Méthode moderne (Chrome 99+, Edge 99+, Safari 16+)
                    if (input.showPicker) {
                        input.showPicker();
                    } else {
                        // Fallback : simuler un clic sur l'input
                        input.focus();
                        input.click();
                    }
                } catch (error) {
                    // Si showPicker() échoue, utiliser le focus
                    input.focus();
                    input.click();
                }
            }
        }

        // Améliorer l'accessibilité des wrappers de date
        document.addEventListener('DOMContentLoaded', function () {
            const dateWrappers = document.querySelectorAll('.date-input-wrapper');
            dateWrappers.forEach(wrapper => {
                const input = wrapper.querySelector('input[type="date"]');
                if (input) {
                    // Rendre le wrapper cliquable
                    wrapper.style.cursor = 'pointer';

                    // Ajouter un événement de clic sur le wrapper
                    wrapper.addEventListener('click', function (e) {
                        // Empêcher le double déclenchement si on clique directement sur l'input
                        if (e.target !== input) {
                            openDatePicker(input.id);
                        }
                    });

                    // S'assurer que l'input lui-même est cliquable partout
                    input.addEventListener('click', function (e) {
                        e.stopPropagation();
                        openDatePicker(input.id);
                    });
                }
            });
        });

        const adultsSelect = document.getElementById('adults');
        const childrenSelect = document.getElementById('children');
        const additionalTravelersContainer = document.getElementById('additional-travelers-container');

        // Fonction pour générer les champs des voyageurs supplémentaires
        function generateTravelerFields() {
            const numAdults = parseInt(adultsSelect.value);
            const numChildren = parseInt(childrenSelect.value);
            const totalTravelers = numAdults + numChildren;

            // Vider le conteneur
            additionalTravelersContainer.innerHTML = '';

            // Le premier voyageur (voyageur principal) utilise les champs existants
            // On génère les champs pour les voyageurs supplémentaires (à partir du 2ème)
            if (totalTravelers > 1) {
                const travelersDiv = document.createElement('div');
                travelersDiv.className = 'form-group additional-travelers-section';
                travelersDiv.innerHTML = '<h3 style="margin-top: 20px; color: #333;"><i class="bx bx-user-plus"></i> Informations des autres voyageurs</h3>';

                // Générer les champs pour chaque voyageur supplémentaire
                for (let i = 2; i <= totalTravelers; i++) {
                    const isChild = i > numAdults;
                    const travelerType = isChild ? 'Enfant' : 'Adulte';
                    const travelerNumber = isChild ? (i - numAdults) : i;

                    const travelerFieldsHTML = `
                        <div class="traveler-fields" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;">
                            <h4 style="color: #555; margin-bottom: 10px;">
                                <i class="bx ${isChild ? 'bx-child' : 'bx-user'}"></i> 
                                ${travelerType} ${travelerNumber}
                            </h4>
                            <div class="form-group">
                                <label for="traveler_firstname_${i}">Nom complet</label>
                                <input type="text" id="traveler_firstname_${i}" name="traveler_firstname_${i}" required>
                            </div>
                        </div>
                    `;

                    travelersDiv.innerHTML += travelerFieldsHTML;
                }

                additionalTravelersContainer.appendChild(travelersDiv);
            }

            // Mettre à jour le récapitulatif après la génération des champs
            if (typeof updateSummary === 'function') {
                updateSummary();
            }
        }

        // Écouter les changements sur les sélecteurs
        adultsSelect.addEventListener('change', generateTravelerFields);
        childrenSelect.addEventListener('change', generateTravelerFields);

        // Générer les champs au chargement de la page
        generateTravelerFields();

        // S'assurer que le récapitulatif est mis à jour au chargement
        if (typeof updateSummary === 'function') {
            setTimeout(function () {
                updateSummary();
            }, 100);
        }
    </script>
</body>

</html>