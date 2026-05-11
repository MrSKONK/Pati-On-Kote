<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pati On Koté - Message envoyé avec succès !</title>
    <link rel="icon" type="image/png" href="./assets/Logo Pati on koté.png">
    <link rel="stylesheet" href="./css/contact.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script src="./js/index.js"></script>
</head>

<body>
    <div class="main-container">
        <header>
            <a href="#" class="logo"><img src="./assets/Logo Pati on koté.png" alt="Logo"></a>
            <nav>
                <ul>
                    <li><a href="index.php"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                    <li><a href="voyages.php"><i class='bx bxs-plane-alt'></i> <strong>Nos Voyages</strong></a></li>
                    <li><a href="reservation.html"><i class='bx bxs-calendar'></i> <strong>Réservation</strong></a></li>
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

        <section class="login">
            <div class="section-title">
                <h1>Kriyé Nou</h1>
            </div>
            <div class="container">
                <?php

                session_start();

                $conn = mysqli_connect("localhost", "root", "", "voyage");
                if (!$conn) {
                    die("Échec de la connexion : " . mysqli_connect_error());
                }

                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nom'], $_POST['email'], $_POST['msg'])) {
                    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
                    $email = mysqli_real_escape_string($conn, $_POST['email']);
                    $message = mysqli_real_escape_string($conn, $_POST['msg']);

                    // Vérification de l'email
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        die("Erreur : Adresse email invalide.");
                    }


                    $sql = "INSERT INTO messages (nom, email, msg, date_envoi) VALUES ('$nom', '$email', '$message', NOW())";

                    if (mysqli_query($conn, $sql)) {
                        echo " 
                            <div class='message-envoye'>
                                <h2>Message envoyé avec succès !</h2>
                                <p>Merci de nous avoir contacté, nous vous répondrons dans les plus brefs délais.</p>
                                <a href='index.html' class='btn-back'>Retour à l'accueil</a>";
                        "</div>";
                    } else {
                        echo "Erreur d'envoi du message: " . mysqli_error($conn);
                    }
                } else {
                    echo "Erreur : Données invalides.";
                }

                mysqli_close($conn);


                /*
                session_start();

                $conn = mysqli_connect("localhost", "root", "", "voyage");
                if (!$conn) {
                    die("Échec de la connexion : " . mysqli_connect_error());
                }

                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nom'], $_POST['email'], $_POST['msg'])) {
                    $nom = trim($_POST['nom']);
                    $email = trim($_POST['email']);
                    $message = trim($_POST['msg']);

                    // Vérifier que les champs ne sont pas vides
                    if (empty($nom) || empty($email) || empty($message)) {
                        die("Erreur : Tous les champs doivent être remplis.");
                    }

                    // Vérification de l'email
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        die("Erreur : Adresse email invalide.");
                    }

                    // Préparation de la requête pour éviter les injections SQL
                    $sql = "INSERT INTO messages (nom, email, msg, date_envoi) VALUES (?, ?, ?, NOW())";
                    $stmt = mysqli_prepare($conn, $sql);

                    if ($stmt) 
                    {
                        mysqli_stmt_bind_param($stmt, "sss", $nom, $email, $message);
                        if (mysqli_stmt_execute($stmt)) {
                            echo "Message envoyé avec succès !";
                        } else {
                            echo "Erreur d'envoi de message : " . mysqli_stmt_error($stmt);
                        }
                        mysqli_stmt_close($stmt);
                    } else {
                        echo "Erreur de préparation de la requête.";
                    }
                } else {
                    echo "Erreur : Données invalides.";
                }

                mysqli_close($conn);
                */
                ?>
            </div>
        </section>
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
</body>

</html>