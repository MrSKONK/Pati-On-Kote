<?php
// Script pour supprimer ou archiver les réservations expirées
include_once("con_bdd.php");

// Trouver les réservations expirées
$now = date('Y-m-d H:i:s');

// Option 1: Mettre à jour le statut des réservations expirées
$stmt = $conn->prepare("UPDATE reservations SET statut_reservation = 'expirée' 
                        WHERE statut = 'en_attente' AND date_expiration < ?");
$stmt->bind_param("s", $now);
$stmt->execute();

// Option 2: Supprimer les réservations expirées
/*
$stmt = $conn->prepare("DELETE FROM reservations 
                        WHERE statut = 'pending' AND date_expiration < ?");
$stmt->bind_param("s", $now);
$stmt->execute();
*/

echo "Nettoyage des réservations expirées terminé.";
?>