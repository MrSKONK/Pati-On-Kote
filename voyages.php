<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pati on koté - Nos Voyages</title>

    <link rel="icon" type="image/png" href="./assets/Logo Pati on koté.png">
    <link rel="stylesheet" type="text/css" href="./css/index.css">
    <link rel="stylesheet" type="text/css" href="./css/voyages.css">
    <link rel="stylesheet" href="./css/loading.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Variable JavaScript pour stocker l'état de connexion -->
    <script>
        var userLoggedIn = <?php echo isset($_SESSION['id_utilisateur']) ? 'true' : 'false'; ?>;
        console.log("État de connexion:", userLoggedIn); // Pour vérifier dans la console
    </script>

    <script src="./js/index.js"></script>
    <script src="./js/filtre.js"></script>
    <script src="./js/like.js"></script>
</head>

<body>

    <!-- Loader -->
    <div class="loader-container" id="loader">
        <img src="./assets/logo2.gif" alt="Chargement…" class="globe">
        <div class="loading-text">Chargement</div>
    </div>

    <div class="main-container">
        <header>
            <a href="#" class="logo"><img src="./assets/Logo Pati on koté.png" alt="Logo"></a>
            <nav>
                <ul>
                    <li><a href="index.php"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                    <li><a href="voyages.php" id="here"><i class='bx bxs-plane-alt'></i> <strong>Nos
                                Voyages</strong></a></li>
                    <li><a href="reservation.php"><i class='bx bxs-calendar'></i> <strong>Réservation</strong></a></li>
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

        <section class="trip">
            <div class="section-title">
                <h1>Koté Ou Pé Alé</h1>
            </div>
            <form method="POST" id="filtre">
                <div class="search-bar">
                    <input type="text" id="searchQuery" name="searchQuery" placeholder="Rechercher un voyage...">
                    <button type="submit" class="search"><i class='bx bx-search'></i></button>
                    <button type="button" onclick="toggleFilter()"><i class='bx bx-filter'></i></button>
                </div>

                <div class="filter-panel" id="filterPanel" style="display: none;">
                    <label for="date">Date de départ :</label>
                    <input type="date" id="date" name="date" min="<?php echo date('Y-m-d'); ?>">

                    <label for="weather">Météo :</label>
                    <select id="weather" name="weather">
                        <option value="">Toutes</option>
                        <option value="Continental">Continental</option>
                        <option value="Désertique">Désertique</option>
                        <option value="Humide">Humide</option>
                        <option value="Méditerranéen">Méditerranéen</option>
                        <option value="Océanique">Océanique</option>
                        <option value="Tempéré">Tempéré</option>
                        <option value="Tropical">Tropical</option>
                    </select>

                    <label for="pricemin">Prix min (€) :</label>
                    <input type="number" id="pricemin" name="pricemin" placeholder="Ex: 500" min="0">

                    <label for="pricemax">Prix max (€) :</label>
                    <input type="number" id="pricemax" name="pricemax" placeholder="Ex: 3500" min="0">

                    <button type="submit">Appliquer</button>
                </div>
            </form>

            <?php


            // Variable pour stocker les messages d'erreur
            $error_message = "";


            // Connexion à la base de données
            include_once('con_bdd.php');

            // Récupération des paramètres de filtrage
            $search = isset($_POST['searchQuery']) ? $_POST['searchQuery'] : "";
            $weather = isset($_POST['weather']) ? $_POST['weather'] : "";
            $date = isset($_POST['date']) ? $_POST['date'] : "";
            $pricemin = isset($_POST['pricemin']) && $_POST['pricemin'] !== '' ? (float) $_POST['pricemin'] : 0;
            $pricemax = isset($_POST['pricemax']) && $_POST['pricemax'] !== '' ? (float) $_POST['pricemax'] : 999999;

            // Sécuriser les entrées
            $search = $conn->real_escape_string($search);
            $weather = $conn->real_escape_string($weather);
            $date = $conn->real_escape_string($date);

            // Construction de la requête SQL de base
            $sql = "SELECT DISTINCT d.id_destination, d.nom, d.pays, d.climat, v.prix, v.date_depart, i.img 
                            FROM destination d
                            JOIN voyage v ON v.id_destination = d.id_destination 
                            JOIN images i ON i.id_destination = d.id_destination 
                            WHERE 1=1";

            // Ajouter les conditions de filtrage
            if (!empty($search)) {
                $sql .= " AND d.nom LIKE '$search%'";
            }

            if (!empty($weather)) {
                $sql .= " AND d.climat LIKE '$weather%'";
            }

            if (!empty($date)) {
                $sql .= " AND v.date_depart >= '$date'";
            }

            $sql .= " AND v.prix >= $pricemin";

            if ($pricemax < 999999) {
                $sql .= " AND v.prix <= $pricemax";
            }

            // Grouper par destination pour éviter les doublons
            $sql .= " GROUP BY d.id_destination ORDER BY d.nom";

            // Exécution de la requête
            $result = $conn->query($sql);

            if (!$result) {
                throw new Exception("Erreur lors de l'exécution de la requête : " . $conn->error);
            }

            // Stockage des voyages dans un tableau
            $voyages = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $voyages[$row['id_destination']] = $row;
                }
            }

            // Récupération des likes de l'utilisateur s'il est connecté
            $user_likes = [];
            if (isset($_SESSION['id_utilisateur'])) {
                $user_id = (int) $_SESSION['id_utilisateur'];
                $likes_sql = "SELECT id_destination FROM likes WHERE id_utilisateur = $user_id";
                $likes_result = $conn->query($likes_sql);

                if (!$likes_result) {
                    throw new Exception("Erreur lors de la récupération des likes : " . $conn->error);
                }

                if ($likes_result->num_rows > 0) {
                    while ($like_row = $likes_result->fetch_assoc()) {
                        $user_likes[] = $like_row['id_destination'];
                    }
                }
            }
            $conn->close();

            ?>

            <?php if (!empty($error_message)): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <div class="trip-list">
                <?php if (empty($voyages)): ?>
                    <p class="no-results">Aucun voyage ne correspond à vos critères de recherche.</p>
                <?php else: ?>
                    <?php foreach ($voyages as $voyage):
                        $is_liked = in_array($voyage['id_destination'], $user_likes);
                        ?>
                        <div class="trip-item" data-id="<?php echo $voyage['id_destination']; ?>">
                            <div class="btn-like <?php echo $is_liked ? 'liked' : ''; ?>">
                                <i class="bx <?php echo $is_liked ? 'bxs-heart' : 'bx-heart'; ?>"></i>
                            </div>

                            <img src="image_bdd/<?php echo htmlspecialchars($voyage['img']); ?>"
                                alt="<?php echo htmlspecialchars($voyage['nom']); ?>">
                            <div class="trip-item2">
                                <p><?php echo htmlspecialchars($voyage['nom']); ?></p>
                            </div>
                            <div class="trip-info">
                                <h2><?php echo htmlspecialchars($voyage['pays']); ?></h2>
                                <p>À partir de <?php echo number_format($voyage['prix'], 2, ',', ' '); ?>€</p>
                                <?php if (!empty($voyage['date_depart'])): ?>
                                    <p>Départ le <?php echo date('d/m/Y', strtotime($voyage['date_depart'])); ?></p>
                                <?php endif; ?>
                                <a href="reservation.php?destination=<?php echo $voyage['id_destination']; ?>"
                                    class="btn">Réserver un vol</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!--
        <section class="activities">
            <div class="section-title2">
                <h1>Sa Ou Pé Fè Anbala</h1>
            </div>

            <div class="activities-container">
                <h2>Activités Disponibles</h2>
            </div>
            <div class="activities-list">
                <?php if (empty($activities)): ?>
                    <p class="no-results">Aucune activité disponible pour les voyages sélectionnés.</p>
                <?php else: ?>
                    <?php foreach ($activities as $activity): ?>
                        <div class="activity-item" data-id="<?php echo $activity['id_activite']; ?>">
                            <img src="image_bdd/<?php echo htmlspecialchars($activity['img']); ?>" alt="<?php echo htmlspecialchars($activity['nom']); ?>">
                            <div class="activity-info">
                                <h2><?php echo htmlspecialchars($activity['nom']); ?></h2>
                                <p>Type : <?php echo htmlspecialchars($activity['type']); ?></p>
                                <p>Prix : <?php echo number_format($activity['prix'], 2, ',', ' '); ?>€</p>
                                <a href="reservation.php?activite=<?php echo $activity['id_activite']; ?>" class="btn">Réserver</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
        </section>
        -->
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
        document.addEventListener('DOMContentLoaded', function () {
            // Masquer le loader après 2 secondes
            setTimeout(function () {
                var loader = document.getElementById('loader');
                if (loader) {
                    loader.style.display = 'none';
                }
            }, 2000);
        });
    </script>
</body>

</html>