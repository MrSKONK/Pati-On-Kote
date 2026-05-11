<?php
// Script de rappel pour les réservations en attente de paiement
include_once("con_bdd.php");

// Trouver les réservations qui expirent dans les 24 heures
$tomorrow = date('Y-m-d H:i:s', strtotime('+24 hours'));
$now = date('Y-m-d H:i:s');

$stmt = $conn->prepare("SELECT r.*, u.email FROM reservations r 
                        JOIN utilisateurs u ON r.id_utilisateur = u.id_utilisateur 
                        WHERE r.statut = 'pending' 
                        AND r.date_expiration BETWEEN ? AND ?");
$stmt->bind_param("ss", $now, $tomorrow);
$stmt->execute();
$result = $stmt->get_result();

// Envoyer des emails de rappel
while ($reservation = $result->fetch_assoc()) {
    $subject = "Rappel : Votre réservation Pati On Koté expire bientôt";
    
    $message = "Bonjour " . $reservation['prenom'] . ",\n\n";
    $message .= "Votre réservation (référence: " . $reservation['reference'] . ") expirera dans moins de 24 heures.\n";
    $message .= "Pour ne pas perdre votre réservation, veuillez finaliser votre paiement en vous connectant à votre espace client.\n\n";
    $message .= "Montant à payer: " . number_format($reservation['prix_total'], 2, ',', ' ') . " €\n";
    $message .= "Date d'expiration: " . date('d/m/Y H:i', strtotime($reservation['date_expiration'])) . "\n\n";
    $message .= "Cordialement,\nL'équipe Pati On Koté";
    
    $headers = "From: noreply@pationkote.com";
    
    mail($reservation['email'], $subject, $message, $headers);
}