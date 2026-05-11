<?php
session_start();
include_once("con_bdd.php");
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Pati On Koté est votre compagnon de voyage idéal, dédié à rendre vos escapades plus simples, accessibles et inoubliables.">
    <meta name="keywords" content="voyage, réservation, circuits, excursions, assistance, bons plans">

    <title>Pati on koté - Accueil</title>

    <link rel="icon" type="image/png" href="./assets/Logo Pati on koté.png">
    <link rel="stylesheet" type="text/css" href="./css/index.css">
    <link rel="stylesheet" href="./css/loading.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script src="./js/carrousel.js"></script>
    <script src="./js/index.js"></script>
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
                    <li><a href="index.php" id="here"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                    <li><a href="voyages.php"><i class='bx bxs-plane-alt'></i> <strong>Nos Voyages</strong></a></li>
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

        <section class="home">
            <div class="section-title">
                <h1>Pati On Koté</h1>
            </div>

            <div class="home-info">
                <p>
                    Depuis sa création, <strong>Pati On Koté</strong> s'est donné pour mission de transformer chaque
                    voyage en une expérience unique et sans souci. Avec des services personnalisés, une transparence
                    totale et un accompagnement dédié, nous vous aidons à explorer le monde en toute sérénité.
                    Préparez-vous à voyager l'esprit léger, l'aventure commence ici ! ✈️🌍
                </p>
            </div>
            <a href="voyages.php" class="btn-discover">Découvrez nos voyages !</a>

            <div class="carousel">
                <div class="carousel-inner">
                    <div class="slide">
                        <img src="Carrousel/Newyork.png" alt="image 1">
                    </div>
                    <div class="slide">
                        <img src="Carrousel/Paris.jpg" alt="image 2">
                    </div>
                    <div class="slide">
                        <img src="Carrousel/Londres.jpg" alt="image 3">
                    </div>
                    <div class="slide">
                        <img src="Carrousel/RIO.png" alt="image 4">
                    </div>
                    <div class="slide">
                        <img src="Carrousel/Japon-Tokyo.jpg" alt="image 5">
                    </div>
                    <div class="slide">
                        <img src="Carrousel/Barcelone.jpeg" alt="image 6">
                    </div>
                </div>
                <div class="carousel-controls">
                    <button id="prev"><i class='bx bx-chevron-left'></i></button>
                    <button id="next"><i class='bx bx-chevron-right'></i></button>
                </div>
                <div class="carousel-dots"></div>
            </div>
        </section>

        <section class="avis">
            <?php
            // Récupérer le nom du client associé au message
            $sql = mysqli_query($conn, "SELECT id_avis, utilisateur.id_utilisateur,utilisateur.nom, commentaire, avis.note,  date_avis 
                FROM avis 
                JOIN utilisateur ON utilisateur.id_utilisateur = avis.id_utilisateur ORDER BY avis.note DESC;");
            ?>

            <?php
            $avis = [];
            if ($sql->num_rows > 0) {
                while ($row = $sql->fetch_assoc()) {
                    $avis[] = $row;
                }
            }
            $conn->close();
            ?>

            <div class="avis-content">
                <div class="">
                    <h2>Sa Moun Ka Pansé</h2>
                </div>

                <div class="avis-container">
                    <?php foreach ($avis as $avis_client): ?>
                        <div class="avis-item">
                            <p class="client-name"><?php echo $avis_client['nom']; ?></p>
                            <div class="stars">
                                <?php
                                $note = $avis_client['note'];
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $note) {
                                        echo '<i class="bx bxs-star"></i>';
                                    } else {
                                        echo '<i class="bx bx-star"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <p class="avis-comment"><?php echo $avis_client['commentaire']; ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>

    <!--Footer start-->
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
</body>

</html>