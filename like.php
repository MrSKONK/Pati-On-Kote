<?php
session_start();
header('Content-Type: application/json');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_utilisateur'])) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur non connecté']);
    exit;
}

// Récupérer les données de la requête
$id_utilisateur = $_SESSION['id_utilisateur'];
$id_destination = isset($_POST['id_destination']) ? intval($_POST['id_destination']) : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Vérifier les données
if ($id_destination <= 0 || !in_array($action, ['like', 'unlike'])) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "voyage";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Erreur de connexion: ' . $conn->connect_error]);
    exit;
}

try {
    if ($action == 'like') {
        // Vérifier si le like existe déjà
        $check_stmt = $conn->prepare("SELECT id_like FROM likes WHERE id_utilisateur = ? AND id_destination = ?");
        $check_stmt->bind_param("ii", $id_utilisateur, $id_destination);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows == 0) {
            // Ajouter un like
            $insert_stmt = $conn->prepare("INSERT INTO likes (id_utilisateur, id_destination) VALUES (?, ?)");
            $insert_stmt->bind_param("ii", $id_utilisateur, $id_destination);
            $insert_stmt->execute();
            $message = "Destination aimée";
        } else {
            $message = "Vous aimez déjà cette destination";
        }
        $action_done = 'liked';
    } else {
        // Supprimer un like
        $delete_stmt = $conn->prepare("DELETE FROM likes WHERE id_utilisateur = ? AND id_destination = ?");
        $delete_stmt->bind_param("ii", $id_utilisateur, $id_destination);
        $delete_stmt->execute();
        $message = "Like retiré";
        $action_done = 'unliked';
    }
    
    // Récupérer le nombre total de likes pour cette destination
    $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM likes WHERE id_destination = ?");
    $count_stmt->bind_param("i", $id_destination);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $total_likes = $count_result->fetch_assoc()['total'];
    
    echo json_encode([
        'success' => true, 
        'message' => $message, 
        'total_likes' => $total_likes, 
        'action' => $action_done
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
} finally {
    $conn->close();
}
?>
