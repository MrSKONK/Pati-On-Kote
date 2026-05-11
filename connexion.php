<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pati On Koté - Connexion réussie</title>
    <link rel="icon" type="image/png" href="./assets/Logo Pati on koté.png">
    <link rel="stylesheet" href="./css/connexion.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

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
        </header>

        <section class="login">
            <div class="section-title">
                <h1>Konèkté'w</h1>
            </div>
            <div class="container">
                <?php
                session_start();

                $conn = mysqli_connect("localhost", "root", "", "voyage");
                if (!$conn) {
                    die("Échec de la connexion : " . mysqli_connect_error());
                }

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    if (isset($_POST['email']) && isset($_POST['password'])) {
                        $mail = mysqli_real_escape_string($conn, $_POST['email']);
                        $mdp = mysqli_real_escape_string($conn, $_POST['password']);

                        $sql = "SELECT * FROM utilisateur WHERE email='$mail' AND mot_de_passe='$mdp'";
                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            $user = mysqli_fetch_assoc($result);

                            if ($user) {
                                $_SESSION["user_id"] = $user["id_utilisateur"];
                                $_SESSION["user_nom"] = $user["nom"];
                                $_SESSION["user_email"] = $user["email"];
                                $_SESSION["user_num_tel"] = $user["num_tel"];

                                echo "Connexion Réussie. Redirection en cours ...";
                                header("refresh:2;url=dashboard.php");
                                exit();
                            } else {
                                echo "Erreur : Impossible de récupérer les données utilisateur.";
                            }
                        } else {
                            echo "Erreur : Email ou mot de passe incorrect.";


                        }
                    } else {
                        echo "Erreur : Champs email ou mot de passe manquants.";
                    }
                } else {
                    echo "Erreur : Requête non valide.";
                }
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