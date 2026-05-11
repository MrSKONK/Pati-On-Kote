<?php
    session_start();
    header('Content-Type: application/json; charset=UTF-8');

    if (isset($_SESSION['user_id'])) {
        echo json_encode([
            "connected" => true,
            "user_nom" => $_SESSION['user_nom'] ?? "Utilisateur"
        ]);
    } else {
        echo json_encode(["connected" => false]);
    }
?>

