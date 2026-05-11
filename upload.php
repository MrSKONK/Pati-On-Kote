<?php 
// Inclure la page de connexion
include_once "con_bdd.php";

$message = "";

// Vérifier que le formulaire a été soumis
if (isset($_POST['send'])) 
{
    // Vérifier que la destination est bien sélectionnée et que l'image est présente
    if (!empty($_POST['desti']) && !empty($_FILES['image']['name'])) 
    {
        $id_desti = $_POST['desti'];
        
        // Récupération du nom et du chemin temporaire de l'image
        $img_nom = $_FILES['image']['name'];
        $tmp_nom = $_FILES['image']['tmp_name'];
        
        // Générer un nom unique pour l'image
        $time = time();
        $nouveau_nom_img = $time . '_' . $img_nom;
        
        // Déplacer l'image vers le dossier de stockage
        if (move_uploaded_file($tmp_nom, "image_bdd/" . $nouveau_nom_img)) 
        {
            // Insérer l'image dans la base de données
            $req = mysqli_query($conn, "INSERT INTO images (id, id_destination, img) VALUES (NULL, '$id_desti', '$nouveau_nom_img')");
            
            if ($req) 
            {
                header("Location: liste.php");
                exit();
            } 
            else 
            {
                $message = "Échec de l'ajout de l'image dans la base de données !";
            }
        } 
        else 
        {
            $message = "Erreur lors de l'upload de l'image. Assurez-vous que la taille est inférieure à 1 Mo.";
        }
    } 
    else 
    {
        $message = "Veuillez remplir tous les champs !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pati on Koté - Upload d'images</title>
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

        <section class="upload">
            <div class="section-title">
                <h1>Voyé On Imaj An Baz La</h1>
            </div>

            <a href="liste.php" class="btn-link">Accéder à la liste des photos</a>

            <p class="error">
            <?php if (!empty($message)) echo $message; ?>
            </p>
        
            <form action="" method="POST" enctype="multipart/form-data"> 
                <input type="file" name="image" required>
                <div class="select">
                    <select name="desti" id="desti" required>
                        <option value="">-- Sélectionnez une destination --</option>
                        <?php
                            // Requête pour afficher les destinations
                            $req = mysqli_query($conn, "SELECT * FROM destination");
                            if (mysqli_num_rows($req) > 0) {
                                while ($row = mysqli_fetch_assoc($req)) {
                                    echo '<option value="' . $row['id_destination'] . '">' . htmlspecialchars($row['nom']) . '</option>';
                                }
                            } else {
                                echo '<option value="">Aucune destination disponible</option>';
                            }
                        ?>
                    </select>
                </div>
                
                <input type="submit" value="Ajouter" name="send">
            </form>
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
