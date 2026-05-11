<?php
// Inclusion de la connexion à la base de données
include_once("con_bdd.php");

// Démarrer la session pour stocker les données de réservation
session_start();

// Vérifier si l'utilisateur est connecté
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

// Si l'action de payer plus tard est demandée mais l'utilisateur n'est pas connecté
if (isset($_POST['pay_later']) && !$is_logged_in) {
    // Stocker l'URL de retour dans la session
    $_SESSION['return_url'] = 'purchase.php';
    // Rediriger vers la page de connexion
    header("Location: connexion.html?redirect=purchase");
    exit;
}

// Fonction pour sauvegarder la réservation en base de données
function saveReservation($conn, $reservation, $user_id, $status = 'en_attente')
{
    // Calculer la date d'expiration (par exemple, 48h après la création)
    $expiration_date = date('Y-m-d H:i:s', strtotime('+48 hours'));

    // Requête SQL corrigée
    $stmt = $conn->prepare("INSERT INTO reservations (
        reference, id_destination, date_depart, date_retour, 
        nb_adultes, nb_enfants, prenom, nom, email, telephone, 
        prix_base, taxes, code_promo, reduction, prix_total, statut_reservation, date_creation, date_expiration) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");

    // bind_param corrigé - types et ordre des paramètres ajustés
    $stmt->bind_param(
        "sissiissssddsddss",
        $reservation['reference'],
        $reservation['id_destination'],
        $reservation['departure_date'],
        $reservation['return_date'],
        $reservation['adults'],
        $reservation['children'],
        $reservation['first_name'],
        $reservation['last_name'],
        $reservation['email'],
        $reservation['phone'],
        $reservation['price_base'],
        $reservation['taxes'],
        $reservation['code_promo'],
        $reservation['reduction'],
        $reservation['price_total'],
        $status,
        $expiration_date
    );

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function sendPayLaterEmail($email, $first_name, $reference, $total, $expiration_date)
{
    $subject = "Votre réservation Pati On Koté est en attente de paiement";

    $message = "Bonjour " . $first_name . ",\n\n";
    $message .= "Votre réservation (référence: " . $reference . ") a été enregistrée avec succès.\n";
    $message .= "Montant à payer: " . number_format($total, 2, ',', ' ') . " €\n";
    $message .= "Votre réservation expirera le " . date('d/m/Y H:i', strtotime($expiration_date)) . "\n\n";
    $message .= "Pour finaliser votre paiement, connectez-vous à votre espace client sur Pati On Koté.\n\n";
    $message .= "Cordialement,\nL'équipe Pati On Koté";

    $headers = "From: noreply@pationkote.com";

    return mail($email, $subject, $message, $headers);
}


// Vérifier si les données du formulaire ont été soumises
if (isset($_POST['send'])) {
    // Récupération des données du formulaire
    $id_desti = $_POST['desti'] ?? '';
    $departure_date = $_POST['departure_date'] ?? '';
    $return_date = $_POST['return_date'] ?? '';
    $adults = $_POST['adults'] ?? 1;
    $children = $_POST['children'] ?? 0;
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone_code = $_POST['phone_code'] ?? '+590';
    $phone = $_POST['phone'] ?? '';
    $code_promo = $_POST['code_promo'] ?? '';

    // Validation des données requises
    if (
        empty($id_desti) || empty($departure_date) || empty($return_date) ||
        empty($first_name) || empty($last_name) || empty($email) || empty($phone)
    ) {
        // Rediriger vers la page de réservation avec un message d'erreur
        header("Location: reservation.php?error=missing_fields");
        exit;
    }

    // Récupération des informations sur la destination
    $stmt = $conn->prepare("SELECT destination.nom, prix FROM voyage JOIN destination ON destination.id_destination = voyage.id_destination WHERE voyage.id_destination = ?");
    $stmt->bind_param("i", $id_desti);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $destination_name = $row['nom'];
        $base_price = $row['prix'];

        // Calcul du prix total
        $adult_price_factor = 1.0; // multiplicateur du prix de base
        $child_price_factor = 0.7; // 70% du prix adulte

        // Prix total des adultes et enfants
        $adults_total_price = $base_price * $adults * $adult_price_factor;
        $children_total_price = $base_price * $children * $child_price_factor;

        $subtotal = $adults_total_price + $children_total_price;
        $tax_rate = 0.15; // 15% de taxes
        $taxes = $subtotal * $tax_rate;
        $total = $subtotal + $taxes;

        // Vérifier si un code promo a été utilisé
        $reduction = 0;
        $reduction_percentage = 0;

        if (!empty($code_promo)) {
            $today = date('Y-m-d');
            $stmt = $conn->prepare("SELECT reduction FROM codes_promo 
                                    WHERE code = ? AND est_actif = 1 
                                    AND date_debut <= ? AND date_fin >= ?");
            $stmt->bind_param("sss", $code_promo, $today, $today);
            $stmt->execute();
            $promo_result = $stmt->get_result();

            if ($promo_row = $promo_result->fetch_assoc()) {
                $reduction_percentage = $promo_row['reduction'];
                $reduction = ($subtotal * $reduction_percentage) / 100; // Appliquer la réduction sur le sous-total avant taxes
                $total = ($subtotal - $reduction) * (1 + $tax_rate); // Recalculer le total avec taxes après réduction
            } else {
                $code_promo = ''; // Code promo invalide
            }
        }

        // Génération d'une référence unique pour la réservation
        $reference = 'RES-' . strtoupper(substr(uniqid(), -6)) . '-' . date('Ymd');

        // Stockage des données de réservation dans la session
        $_SESSION['reservation'] = [
            'reference' => $reference,
            'id_destination' => $id_desti,
            'destination_name' => $destination_name,
            'departure_date' => $departure_date,
            'return_date' => $return_date,
            'adults' => $adults,
            'children' => $children,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone_code' => $phone_code,
            'phone' => $phone,
            'price_base' => $subtotal,
            'taxes' => $taxes,
            'code_promo' => $code_promo,
            'reduction' => $reduction,
            'reduction_percentage' => $reduction_percentage,
            'price_total' => $total
        ];
    } else {
        // Destination non trouvée
        header("Location: reservation.php?error=invalid_destination");
        exit;
    }
} elseif (isset($_SESSION['reservation'])) {
    // Récupération des données de réservation depuis la session
    $reservation = $_SESSION['reservation'];
    $reference = $reservation['reference'];
    $destination_name = $reservation['destination_name'];
    $departure_date = $reservation['departure_date'];
    $return_date = $reservation['return_date'];
    $adults = $reservation['adults'];
    $children = $reservation['children'];
    $first_name = $reservation['first_name'];
    $last_name = $reservation['last_name'];
    $email = $reservation['email'];
    $phone_code = $reservation['phone_code'];
    $phone = $reservation['phone'];
    $subtotal = $reservation['price_base'];
    $taxes = $reservation['taxes'];
    $code_promo = $reservation['code_promo'];
    $reduction = $reservation['reduction'];
    $reduction_percentage = $reservation['reduction_percentage'];
    $total = $reservation['price_total'];
} else {
    // Aucune donnée de réservation disponible
    header("Location: reservation.php");
    exit;
}

// Si "Payer plus tard" est demandé et que l'utilisateur est connecté
if (isset($_POST['pay_later']) && $is_logged_in) {
    if (saveReservation($conn, $_SESSION['reservation'], $user_id, 'en_attente')) {
        // Envoyer un email de confirmation
        $expiration_date = date('Y-m-d H:i:s', strtotime('+48 hours'));
        sendPayLaterEmail(
            $_SESSION['reservation']['email'],
            $_SESSION['reservation']['first_name'],
            $_SESSION['reservation']['reference'],
            $_SESSION['reservation']['price_total'],
            $expiration_date
        );

        // Rediriger vers le dashboard avec un message de succès
        header("Location: dashboard.php?success=reservation_saved");
        exit;
    } else {
        // Erreur lors de l'enregistrement
        header("Location: purchase.php?error=save_failed");
    }
}

// Si le paiement est confirmé
if (isset($_POST['confirm_payment'])) {
    if ($is_logged_in) {
        // Enregistrer la réservation avec le statut "payé"
        if (saveReservation($conn, $_SESSION['reservation'], $user_id, 'validé')) {
            // Rediriger vers une page de confirmation
            header("Location: confirmation.php?reference=" . $reference);
            exit;
        } else {
            // Erreur lors de l'enregistrement
            header("Location: purchase.php?error=payment_failed");
        }
    } else {
        // Rediriger vers la connexion si l'utilisateur n'est pas connecté
        $_SESSION['return_url'] = 'purchase.php';
        header("Location: connexion.html?redirect=purchase");
        exit;
    }
}

// Durée du séjour
$departure = new DateTime($departure_date);
$return = new DateTime($return_date);
$duration = $departure->diff($return)->days;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Logo Pati on koté.png">
    <title>Pati on koté - Paiement</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="reservation.css">
    <link rel="stylesheet" href="purchase.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="index.js"></script>
</head>

<body>
    <div class="main-container">
        <header>
            <a href="#" class="logo"><img src="Logo Pati on koté.png" alt="Logo"></a>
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
                    if ($error == 'save_failed') {
                        echo "Une erreur est survenue lors de l'enregistrement de votre réservation.";
                    } elseif ($error == 'payment_failed') {
                        echo "Une erreur est survenue lors du traitement de votre paiement.";
                    }
                    ?>
                </div>
            <?php endif; ?>

            <div class="payment-container">
                <div class="payment-progress">
                    <div class="progress-step completed">
                        <div class="step-number">1</div>
                        <div class="step-label">Réservation</div>
                    </div>
                    <div class="progress-line completed"></div>
                    <div class="progress-step active">
                        <div class="step-number">2</div>
                        <div class="step-label">Paiement</div>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step">
                        <div class="step-number">3</div>
                        <div class="step-label">Confirmation</div>
                    </div>
                </div>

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
                            <i class='bx bxs-package'></i> Référence de commande:
                            <strong><?php echo $reference; ?></strong>
                        </div>

                        <form id="payment-form" method="post" action="">
                            <div class="payment-agreement">
                                <label>
                                    <input type="checkbox" id="terms-agreement" required>
                                    J'accepte les <a href="CGV.html" target="_blank">conditions générales de vente</a>
                                </label>
                            </div>

                            <div class="payment-options">
                                <div id="paypal-button-container">
                                    <script src="https://www.paypal.com/sdk/js?client-id=test"></script>
                                    <script>
                                        paypal.Buttons({
                                            createOrder: function (data, actions) {
                                                return actions.order.create({
                                                    purchase_units: [{
                                                        amount: {
                                                            value: '<?php echo number_format($total, 2, '.', ''); ?>'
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

                                <div class="pay-later-option">
                                    <p>Ou</p>
                                    <button type="submit" name="pay_later" class="btn-pay-later">
                                        <i class='bx bx-time'></i> Payer plus tard
                                    </button>
                                    <p class="pay-later-note">
                                        <?php if ($is_logged_in): ?>
                                            Enregistrez votre réservation et payez ultérieurement depuis votre espace
                                            client.
                                        <?php else: ?>
                                            Connectez-vous pour enregistrer votre réservation et payer ultérieurement.
                                        <?php endif; ?>

                                        <?php if (isset($_GET['success']) && $_GET['success'] == 'reservation_saved'): ?>
                                        <div class="alert alert-success">
                                            <i class='bx bx-check-circle'></i> Votre réservation a été enregistrée avec
                                            succès. Vous pouvez la finaliser à tout moment depuis cette page.<a
                                                href="dashboard1.php"></a>
                                        </div>
                                    <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="payment-summary">
                        <h3>Récapitulatif de votre commande</h3>

                        <div class="summary-details">
                            <div class="summary-header">
                                <h4><i class='bx bxs-plane-alt'></i> <?php echo htmlspecialchars($destination_name); ?>
                                </h4>
                                <p><i class="bx bx-calendar"></i> Du
                                    <?php echo date('d/m/Y', strtotime($departure_date)); ?> au
                                    <?php echo date('d/m/Y', strtotime($return_date)); ?></p>
                                <p><?php echo $duration; ?> jour<?php echo $duration > 1 ? 's' : ''; ?></p>
                            </div>

                            <div class="summary-travelers">
                                <p><i class='bx bx-male'></i> <?php echo $adults; ?>
                                    adulte<?php echo $adults > 1 ? 's' : ''; ?><?php echo $children > 0 ? ' et ' . $children . ' enfant' . ($children > 1 ? 's' : '') : ''; ?>
                                </p>
                                <p><i class='bx bxs-user'></i>
                                    <?php echo htmlspecialchars($first_name . ' ' . $last_name); ?></p>
                                <p><i class='bx bxs-envelope'></i> <?php echo htmlspecialchars($email); ?></p>
                                <p><i class='bx bxs-phone'></i>
                                    <?php echo htmlspecialchars($phone_code . ' ' . $phone); ?></p>
                            </div>

                            <div class="summary-pricing">
                                <div class="price-line">
                                    <span>Prix de base</span>
                                    <span><?php echo number_format($subtotal, 2, ',', ' '); ?> €</span>
                                </div>

                                <?php if ($reduction > 0): ?>
                                    <div class="price-line discount">
                                        <span>Réduction <?php echo htmlspecialchars($code_promo); ?></span>
                                        <span>-<?php echo number_format($reduction, 2, ',', ' '); ?> €</span>
                                    </div>
                                <?php endif; ?>

                                <div class="price-line">
                                    <span>Taxes et frais</span>
                                    <span><?php echo number_format($taxes, 2, ',', ' '); ?> €</span>
                                </div>

                                <div class="price-line total">
                                    <span>Total</span>
                                    <span><?php echo number_format($total, 2, ',', ' '); ?> €</span>
                                </div>
                            </div>
                        </div>

                        <div class="payment-assistance">
                            <h4><i class='bx bx-support'></i> Besoin d'aide ?</h4>
                            <p><i class='bx bxs-phone'></i> +590 XXX XXX XXX</p>
                            <p><i class='bx bxs-envelope'></i> support@pationkote.com</p>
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
                <p><i class='bx bxs-phone'></i> +590 XXX XXX XXX</p>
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