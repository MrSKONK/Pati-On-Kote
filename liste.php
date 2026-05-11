<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pati On Koté - Gestionnaire d'images</title>
    <link rel="icon" type="image/png" href="Logo Pati on koté.png">
    <link rel="stylesheet" href="upload.css">
    <link rel="stylesheet" href="index.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="main-container">
        <header>
            <a href="#" class="logo"><img src="Logo Pati on koté.png" alt="Logo"></a>
            <nav>
                <ul>
                    <li><a href="index.php" id="here"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                    <li><a href="voyages.php"><i class='bx bxs-plane-alt'></i> <strong>Nos Voyages</strong></a></li>
                    <li><a href="reservation.html"><i class='bx bxs-calendar'></i> <strong>Réservation</strong></a></li>
                    <li><a href="contact.html"><i class='bx bxs-chat'></i> <strong>Contact</strong></a></li>
                </ul>
            </nav>

            <div class="authentification">
                <a href="inscription.html" class="btn register"><i class='bx bx-user-plus'></i> S'inscrire</a>
                <a href="connexion.html" class="btn login"><i class='bx bx-log-in'></i> Se connecter</a>
            </div>
        </header>

        <section class="images">
            <div class="section-title">
                <h1>Imaj An Baz An Nou</h1>
            </div>

            <a class= "btn add photo" href="upload.php" class="link">Ajouter une photo</a>

            <?php
                //inclure la page de connexion
                include_once "con_bdd.php";
                //afficher la liste des photos qui sont dans la base de donnée
                $req = mysqli_query($conn , "SELECT * FROM images");

                //verifier que la liste n'est pas vide
                if(mysqli_num_rows($req) < 1){
                    ?>
                    <p class="vide_message">La liste des photos est vide.</p>
                    <?php
                }

                //afficher la liste des photos
                while($row = mysqli_fetch_assoc($req)){
                    ?>         
                        <div class="box">
                            <img  class="img_principal" src="image_bdd/<?=$row['img']?>">
                            <a class="delete_btn" href="delete.php?id=<?=$row['id']?>">
                            <i class='bx bxs-x-circle'></i>
                            </a>
                        </div>
                    <?php
                }
            ?>

        </section>
    </div>
    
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