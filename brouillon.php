<?php
session_start();
include_once('con_bdd.php'); // connexion mysqli

// Vérifier si l'utilisateur est connecté
$id_utilisateur = $_SESSION['id_utilisateur'] ?? null;

// Récupération des paramètres de filtrage
$search = isset($_POST['searchQuery']) ? $_POST['searchQuery'] : "";
$weather = isset($_POST['weather']) ? $_POST['weather'] : "";
$date = isset($_POST['date']) ? $_POST['date'] : "";
$pricemin = isset($_POST['pricemin']) && $_POST['pricemin'] !== '' ? (float)$_POST['pricemin'] : 0;
$pricemax = isset($_POST['pricemax']) && $_POST['pricemax'] !== '' ? (float)$_POST['pricemax'] : 999999;

// Sécuriser les entrées
$search = $conn->real_escape_string($search);
$weather = $conn->real_escape_string($weather);
$date = $conn->real_escape_string($date);

// Gestion des likes
if ($id_utilisateur && isset($_GET['like']) && isset($_GET['voyage'])) {
    $id_voyage = (int) $_GET['voyage'];
    $like_action = (int) $_GET['like'];

    // Vérifier si le like existe déjà
    $stmt = $conn->prepare("SELECT id_like FROM likes WHERE id_utilisateur = ? AND id_voyage = ?");
    $stmt->bind_param("ii", $id_utilisateur, $id_voyage);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->fetch_assoc()) {
        // Mise à jour
        $update = $conn->prepare("UPDATE likes SET a_like = ? WHERE id_utilisateur = ? AND id_voyage = ?");
        $update->bind_param("iii", $like_action, $id_utilisateur, $id_voyage);
        $update->execute();
    } else {
        // Insertion
        $insert = $conn->prepare("INSERT INTO likes (id_utilisateur, id_voyage, a_like) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $id_utilisateur, $id_voyage, $like_action);
        $insert->execute();
    }
}

// Construction de la requête SQL pour afficher les voyages
$sql = "SELECT DISTINCT d.id_destination, d.nom, d.pays, d.climat, v.prix, v.date_depart, v.date_retour, i.img, v.id_voyage 
        FROM destination d
        JOIN voyage v ON v.id_destination = d.id_destination 
        JOIN images i ON i.id_destination = d.id_destination 
        WHERE v.prix BETWEEN $pricemin AND $pricemax";

if (!empty($search)) {
    $sql .= " AND d.nom LIKE '$search%'";
}
if (!empty($weather)) {
    $sql .= " AND d.climat LIKE '$weather%'";
}
if (!empty($date)) {
    $sql .= " AND v.date_depart >= '$date'";
}

$result = $conn->query($sql);
$voyages = [];
while ($row = $result->fetch_assoc()) {
    $voyages[] = $row;
}

// Récupération des likes
$likes = [];
if ($id_utilisateur) {
    $stmt = $conn->prepare("SELECT id_voyage, a_like FROM likes WHERE id_utilisateur = ?");
    $stmt->bind_param("i", $id_utilisateur);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $likes[$row['id_voyage']] = $row['a_like'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voyages</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="voyages.css">
</head>
<body>
    <h2>Liste des voyages</h2>

    <form method="POST" action="">
        <input type="text" name="searchQuery" placeholder="Destination" value="<?= htmlspecialchars($search) ?>">
        <input type="text" name="weather" placeholder="Climat" value="<?= htmlspecialchars($weather) ?>">
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
        <input type="number" name="pricemin" placeholder="Prix min" value="<?= htmlspecialchars($pricemin) ?>">
        <input type="number" name="pricemax" placeholder="Prix max" value="<?= htmlspecialchars($pricemax) ?>">
        <button type="submit">Filtrer</button>
    </form>

    <?php foreach ($voyages as $voyage): ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h3><?= htmlspecialchars($voyage['nom']) ?> (<?= htmlspecialchars($voyage['pays']) ?>)</h3>
            <p>Départ : <?= htmlspecialchars($voyage['date_depart']) ?> ➔ Retour : <?= htmlspecialchars($voyage['date_retour'] ?? 'Non spécifié') ?></p>
            <p>Prix : <?= htmlspecialchars($voyage['prix']) ?> €</p>
            <img src="<?= htmlspecialchars($voyage['img']) ?>" alt="Image" width="200">

            <?php if ($id_utilisateur): ?>
                <?php
                $already_liked = isset($likes[$voyage['id_voyage']]) && $likes[$voyage['id_voyage']] == 1;
                ?>
                <a href="voyages.php?like=<?= $already_liked ? 0 : 1 ?>&voyage=<?= $voyage['id_voyage'] ?>" style="text-decoration:none;">
                    <?= $already_liked ? "💔 Retirer le Like" : "❤️ Liker" ?>
                </a>
            <?php else: ?>
                <p><em>Connectez-vous pour liker ce voyage.</em></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</body>
</html>
