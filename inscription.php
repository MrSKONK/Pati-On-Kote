<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Pati On Koté - Inscription réussie </title>
    <link rel="icon" type="image/png" href="Logo Pati on koté.png">
    <link rel="stylesheet" href="inscription.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="main-container">
        <header>
            <a href="#" class="logo"><img src="Logo Pati on koté.png" alt="Logo"></a>
            <nav>
                <ul>
                    <li><a href="index.php"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                    <li><a href="voyages.php"><i class='bx bxs-plane-alt'></i> <strong>Nos Voyages</strong></a></li>
                    <li><a href="reservation.php"><i class='bx bxs-calendar'></i> <strong>Réservation</strong></a></li>
                    <li><a href="contact.html"><i class='bx bxs-chat'></i> <strong>Contact</strong></a></li>
                </ul>
            </nav>
        </header>

        <section class="login">
            <div class="section-title">
                <h1>Enskri'w</h1>
            </div>
            <div class="container">
                <h2>Inscription Réussie <i class='bx bx-check-double'></i></h2>

                <?php

                    $conn = mysqli_connect("localhost","root","", "voyage");
                    if (!$conn) 
                    {
                        die("Échec de la connexion : " . mysqli_connect_error());
                    }

                    $nom = $_POST['name'];
                    $mail = $_POST['email'];
                    $tel = $_POST['num_tel'];
                    $password = $_POST['password'];
                    $cpassword= $_POST['confirm_password'];

                    if($password != $cpassword) 
                    {
                        echo "Les mots de passe ne correspondent pas";
                    }
                    else
                    {
                        $sql = "INSERT INTO utilisateur (nom, email, mot_de_passe,date_inscription) VALUES ('$nom', '$mail', '$password',CURRENT_DATE())";
                        if (mysqli_query($conn, $sql)) 
                        {
                            echo "";
                        } 
                        else 
                        {
                            echo "Erreur d'inscription: " . $sql . "<br>" . mysqli_error($conn);
                        }
                    }
                ?>
            </div>
        </section>
    </div>
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3><i class='bx bxs-plane-alt'></i> À propos</h3>
                <p>Pati On Koté est votre compagnon de voyage idéal, dédié à rendre vos escapades plus simples, accessibles et inoubliables.</p>
                <p>Que vous rêviez d’une aventure exotique, d’un city trip ou d’une évasion détente, nous vous accompagnons à chaque étape pour une expérience sans souci.</p>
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
                    <a href="https://www.facebook.com" aria-label="Facebook"><i class='bx bxl-facebook' ></i></a>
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