<?php
// Inclusion de la connexion à la base de données
include_once("con_bdd.php");

// Vérifier si l'utilisateur est administrateur (à adapter selon votre système d'authentification)
// if (!isAdmin()) {
//     header("Location: connexion.php");
//     exit;
// }

// Traitement du formulaire de mise à jour
if (isset($_POST['update_prices'])) {
    foreach ($_POST['prix'] as $id => $prix) {
        if (is_numeric($prix)) {
            $stmt = $conn->prepare("UPDATE voyage SET prix = ? WHERE id_destination = ?");
            $stmt->bind_param("di", $prix, $id);
            $stmt->execute();
        }
    }
    $message = "Prix mis à jour avec succès!";
}

// Récupération des destinations et de leurs prix
$destinations = [];
$stmt = $conn->prepare("SELECT destination.id_destination, nom, prix FROM voyage JOIN destination ON destination.id_destination = voyage.id_destination ORDER BY nom");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $destinations[] = $row;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration des prix - Pati on koté</title>
    <link rel="icon" type="image/png" href="Logo Pati on koté.png">
    <link rel="stylesheet" href="index.css">
    <style>
        .admin-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .price-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .price-table th, .price-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .price-table th {
            background-color: #f2f2f2;
        }
        .price-input {
            width: 100px;
            padding: 5px;
        }
        .success-message {
            background-color: #dff0d8;
            color: #3c763d;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1>Administration des prix des destinations</h1>
        
        <?php if (isset($message)): ?>
            <div class="success-message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Destination</th>
                        <th>Prix (€)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($destinations as $destination): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($destination['id_destination']); ?></td>
                        <td><?php echo htmlspecialchars($destination['nom']); ?></td>
                        <td>
                            <input type="number" 
                                   name="prix[<?php echo $destination['id_destination']; ?>]" 
                                   value="<?php echo htmlspecialchars($destination['prix']); ?>" 
                                   step="0.01" 
                                   min="0" 
                                   class="price-input">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <button type="submit" name="update_prices" style="margin-top: 20px; padding: 10px 20px;">
                Mettre à jour les prix
            </button>
        </form>
        
        <p style="margin-top: 20px;">
            <a href="index.php">Retour à l'accueil</a>
        </p>
    </div>
</body>
</html>
