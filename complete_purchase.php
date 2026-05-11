<?php
// Démarrer la session
session_start();

// Inclusion de la connexion à la base de données
include_once("con_bdd.php");

// Vérifier si l'utilisateur est connecté
$is_logged_in = isset($_SESSION['user_id']);

if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.html");
    exit;
}

// Vérifier si une référence de réservation est fournie
if (!isset($_GET['reference'])) {
    header("Location: dashboard.php?error=no_reference");
    exit;
}

$reference = $_GET['reference'];
$user_id = $_SESSION['user_id'];
$nom = $_SESSION['user_nom'];

// Récupérer les détails de la réservation
$stmt = $conn->prepare("SELECT * FROM reservations WHERE reference = ? AND id_utilisateur = ? AND statut_reservation = 'en_attente'");
$stmt->bind_param("si", $reference, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Vérifier si la référence existe déjà
    $check_stmt = $conn->prepare("SELECT * FROM reservations WHERE reference = ?");
    $check_stmt->bind_param("s", $reference);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows === 0) {
        echo "Erreur : La référence $reference n'existe pas.";
    } else {
        echo "Erreur : La référence existe mais le user_id ou le nom ou le statut ne correspondent pas.<br>";
        echo "Debug envoyé : user_id=$user_id, nom=$nom<br>";

        while ($row = $check_result->fetch_assoc()) {
            echo "Dans la base : id_utilisateur=" . $row['id_utilisateur'] . ", nom=" . $row['nom'] . ", statut_reservation=" . $row['statut_reservation'] . "<br>";
        }
    }
    exit;
}

// Récupérer les données de la réservation
$reservation = $result->fetch_assoc();

// Récupérer le nom de la destination
$stmt_dest = $conn->prepare("SELECT nom FROM destination WHERE id_destination = ?");
$stmt_dest->bind_param("i", $reservation['id_destination']);
$stmt_dest->execute();
$dest_result = $stmt_dest->get_result();
$destination = $dest_result->fetch_assoc();

// Si le paiement est confirmé
if (isset($_POST['confirm_payment'])) {
    // Mettre à jour le statut de la réservation
    $stmt = $conn->prepare("UPDATE reservations SET statut_paiement = 'accepté', date_paiement = NOW() WHERE reference = ?");
    $stmt->bind_param("s", $reference);

    if ($stmt->execute()) {
        // Rediriger vers une page de confirmation
        header("Location: confirmation.php?reference=" . $reference);
        exit;
    } else {
        // Erreur lors de la mise à jour
        header("Location: complete_purchase.php?reference=" . $reference . "&error=payment_failed");
    }
}

// Calculer la durée du séjour
$departure = new DateTime($reservation['date_depart']);
$return = new DateTime($reservation['date_retour']);
$duration = $departure->diff($return)->days;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Logo Pati on koté.png">
    <title>Pati on koté - Finaliser le paiement</title>
    <link rel="stylesheet" href="./css/index.css">
    <link rel="stylesheet" href="./css/reservation.css">
    <link rel="stylesheet" href="./css/purchase.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="./js/index.js"></script>
</head>

<body>
    <header>
        <a href="#" class="logo"><img src="./assets/Logo Pati on koté.png" alt="Logo"></a>
        <nav>
            <ul>
                <li><a href="index.php"><i class='bx bxs-home'></i> <strong>Accueil</strong></a></li>
                <li><a href="voyages.php"><i class='bx bxs-plane-alt'></i> <strong>Nos Voyages</strong></a></li>
                <li><a href="reservation.php" id="here"><i class='bx bxs-calendar'></i> <strong>Réservation</strong></a>
                </li>
                <li><a href="contact.html"><i class='bx bxs-chat'></i> <strong>Contact</strong></a></li>
            </ul>
        </nav>

        <div class="authentification">
            <!-- Boutons visibles uniquement si l'utilisateur N'EST PAS connecté -->
            <div id="guest-buttons" class="<?php echo $is_logged_in ? 'hidden' : ''; ?>">
                <a href="inscription.html" class="btn-register"><i class='bx bx-user-plus'></i> S'inscrire</a>
                <a href="connexion.html" class="btn-login"><i class='bx bx-log-in'></i> Se connecter</a>
            </div>

            <!-- Menu utilisateur (caché par défaut) -->
            <div id="user-menu" class="<?php echo $is_logged_in ? '' : 'hidden'; ?>">
                <span
                    id="user_nom"><?php echo isset($_SESSION['user_nom']) ? htmlspecialchars($_SESSION['user_nom']) : ''; ?></span>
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
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php
                $error = $_GET['error'];
                if ($error == 'payment_failed') {
                    echo "Une erreur est survenue lors du traitement de votre paiement.";
                }
                ?>
            </div>
        <?php endif; ?>

        <div class="payment-container">
            <h1>Finaliser votre paiement</h1>

            <div class="payment-content">
                <div class="payment-details">
                    <h2><i class='bx bxs-credit-card'></i> Paiement sécurisé</h2>
                    <div class="security-info">
                        <div><i class='bx bxs-lock-alt'></i> Paiement 100% sécurisé</div>
                        <div class="payment-logos">
                            <i class='bx bxl-visa' alt="Visa"></i>
                            <i class='bx bxl-mastercard' alt="MasterCard"></i>
                        </div>
                    </div>

                    <div class="order-reference">
                        <i class='bx bxs-package'></i> Référence de commande: <strong><?php echo $reference; ?></strong>
                    </div>

                    <form id="payment-form" method="post" action="">
                        <div id="paypal-button-container">
                            <script src="https://www.paypal.com/sdk/js?client-id=test"></script>
                            <script>
                                paypal.Buttons({
                                    createOrder: function (data, actions) {
                                        return actions.order.create({
                                            purchase_units: [{
                                                amount: {
                                                    value: '<?php echo number_format($reservation['prix_total'], 2, '.', ''); ?>'
                                                }
                                            }]
                                        });
                                    },
                                    onApprove: function (data, actions) {
                                        // Simuler le paiement réussi
                                        document.getElementById('confirm_payment').value = 'true';
                                        document.getElementById('payment-form').submit();
                                    }
                                }).render('#paypal-button-container');
                            </script>
                        </div>

                        <input type="hidden" name="confirm_payment" id="confirm_payment" value="">
                    </form>
                </div>

                <div class="payment-summary">
                    <h3>Récapitulatif de votre commande</h3>

                    <div class="summary-details">
                        <div class="summary-header">
                            <h4><i class='bx bxs-plane-alt'></i> <?php echo htmlspecialchars($destination['nom']); ?>
                            </h4>
                            <p><i class="bx bx-calendar"></i> Du
                                <?php echo date('d/m/Y', strtotime($reservation['date_depart'])); ?> au
                                <?php echo date('d/m/Y', strtotime($reservation['date_retour'])); ?>
                            </p>
                            <p><?php echo $duration; ?> jour<?php echo $duration > 1 ? 's' : ''; ?></p>
                        </div>

                        <div class="summary-travelers">
                            <p><i class='bx bx-male'></i> <?php echo $reservation['nb_adultes']; ?>
                                adulte<?php echo $reservation['nb_adultes'] > 1 ? 's' : ''; ?><?php echo $reservation['nb_enfants'] > 0 ? ' et ' . $reservation['nb_enfants'] . ' enfant' . ($reservation['nb_enfants'] > 1 ? 's' : '') : ''; ?>
                            </p>
                            <p><i class='bx bxs-user'></i>
                                <?php echo htmlspecialchars($reservation['prenom'] . ' ' . $reservation['nom']); ?></p>
                            <p><i class='bx bxs-envelope'></i> <?php echo htmlspecialchars($reservation['email']); ?>
                            </p>
                            <p><i class='bx bxs-phone'></i> <?php echo htmlspecialchars($reservation['telephone']); ?>
                            </p>
                        </div>

                        <div class="summary-pricing">
                            <div class="price-line">
                                <span>Prix de base</span>
                                <span><?php echo number_format($reservation['prix_base'], 2, ',', ' '); ?> €</span>
                            </div>

                            <?php if ($reservation['reduction'] > 0): ?>
                                <div class="price-line discount">
                                    <span>Réduction <?php echo htmlspecialchars($reservation['code_promo']); ?></span>
                                    <span>-<?php echo number_format($reservation['reduction'], 2, ',', ' '); ?> €</span>
                                </div>
                            <?php endif; ?>

                            <div class="price-line">
                                <span>Taxes et frais</span>
                                <span><?php echo number_format($reservation['taxes'], 2, ',', ' '); ?> €</span>
                            </div>

                            <div class="price-line total">
                                <span>Total</span>
                                <span><?php echo number_format($reservation['prix_total'], 2, ',', ' '); ?> €</span>
                            </div>
                        </div>
                    </div>
                </div>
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
</body>

</html>