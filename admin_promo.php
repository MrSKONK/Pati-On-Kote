<?php
// Inclusion de la connexion à la base de données
include_once("con_bdd.php");

// Vérifier si l'utilisateur est administrateur (à adapter selon votre système d'authentification)
// if (!isAdmin()) {
//     header("Location: connexion.php");
//     exit;
// }

// Variables pour les messages
$message = $error = '';

// Traitement de l'ajout d'un nouveau code promo
if (isset($_POST['add_promo'])) {
    $code = trim($_POST['code']);
    $reduction = floatval($_POST['reduction']);
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $description = trim($_POST['description']);
    $est_actif = isset($_POST['est_actif']) ? 1 : 0;
    
    // Validation
    if (empty($code) || $reduction <= 0 || $reduction > 100 || empty($date_debut) || empty($date_fin)) {
        $error = "Veuillez remplir tous les champs correctement.";
    } else {
        // Vérifier si le code existe déjà
        $stmt = $conn->prepare("SELECT id FROM codes_promo WHERE code = ?");
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Ce code promo existe déjà.";
        } else {
            // Insérer le nouveau code
            $stmt = $conn->prepare("INSERT INTO codes_promo (code, reduction, date_debut, date_fin, description, est_actif) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdsssi", $code, $reduction, $date_debut, $date_fin, $description, $est_actif);
            
            if ($stmt->execute()) {
                $message = "Le code promo a été ajouté avec succès.";
            } else {
                $error = "Erreur lors de l'ajout du code promo: " . $stmt->error;
            }
        }
    }
}

// Traitement de la suppression d'un code promo
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    $stmt = $conn->prepare("DELETE FROM codes_promo WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = "Le code promo a été supprimé avec succès.";
    } else {
        $error = "Erreur lors de la suppression du code promo.";
    }
}

// Traitement de la mise à jour du statut actif/inactif
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    
    // D'abord, récupérer le statut actuel
    $stmt = $conn->prepare("SELECT est_actif FROM codes_promo WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $nouveau_statut = $row['est_actif'] ? 0 : 1;
        
        $stmt = $conn->prepare("UPDATE codes_promo SET est_actif = ? WHERE id = ?");
        $stmt->bind_param("ii", $nouveau_statut, $id);
        
        if ($stmt->execute()) {
            $message = "Le statut du code promo a été mis à jour.";
        } else {
            $error = "Erreur lors de la mise à jour du statut.";
        }
    }
}

// Mise à jour d'un code promo existant
if (isset($_POST['update_promo']) && isset($_POST['edit_id']) && is_numeric($_POST['edit_id'])) {
    $id = intval($_POST['edit_id']);
    $code = trim($_POST['edit_code']);
    $reduction = floatval($_POST['edit_reduction']);
    $date_debut = $_POST['edit_date_debut'];
    $date_fin = $_POST['edit_date_fin'];
    $description = trim($_POST['edit_description']);
    $est_actif = isset($_POST['edit_est_actif']) ? 1 : 0;
    
    // Validation
    if (empty($code) || $reduction <= 0 || $reduction > 100 || empty($date_debut) || empty($date_fin)) {
        $error = "Veuillez remplir tous les champs correctement.";
    } else {
        // Vérifier si le code existe déjà pour un autre ID
        $stmt = $conn->prepare("SELECT id FROM codes_promo WHERE code = ? AND id != ?");
        $stmt->bind_param("si", $code, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Ce code promo existe déjà.";
        } else {
            // Mettre à jour le code
            $stmt = $conn->prepare("UPDATE codes_promo SET code = ?, reduction = ?, date_debut = ?, date_fin = ?, description = ?, est_actif = ? WHERE id = ?");
            $stmt->bind_param("sdsssii", $code, $reduction, $date_debut, $date_fin, $description, $est_actif, $id);
            
            if ($stmt->execute()) {
                $message = "Le code promo a été mis à jour avec succès.";
            } else {
                $error = "Erreur lors de la mise à jour du code promo: " . $stmt->error;
            }
        }
    }
}

// Récupération des codes promo
$codes_promo = [];
$stmt = $conn->prepare("SELECT * FROM codes_promo ORDER BY date_creation DESC");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $codes_promo[] = $row;
}

// Vérifier s'il y a un ID pour l'édition
$edit_mode = false;
$edit_data = null;

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id = intval($_GET['edit']);
    
    $stmt = $conn->prepare("SELECT * FROM codes_promo WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($edit_data = $result->fetch_assoc()) {
        $edit_mode = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Logo Pati on koté.png">
    <title>Administration des codes promo - Pati on koté</title>
    <link rel="icon" type="image/png" href="Logo Pati on koté.png">
    <link rel="stylesheet" href="index.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .promo-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
            margin-top: 20px;
        }
        .promo-form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .promo-table {
            width: 100%;
            border-collapse: collapse;
        }
        .promo-table th, .promo-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .promo-table th {
            background-color: #f2f2f2;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        .btn-primary {
            background-color: #4CAF50;
            color: white;
        }
        .btn-danger {
            background-color: #f44336;
            color: white;
        }
        .btn-warning {
            background-color: #ff9800;
            color: white;
        }
        .btn-info {
            background-color: #2196F3;
            color: white;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #dff0d8;
            color: #3c763d;
        }
        .alert-danger {
            background-color: #f2dede;
            color: #a94442;
        }
        .status-active, .status-inactive {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
        .status-active {
            background-color: #dff0d8;
            color: #3c763d;
        }
        .status-inactive {
            background-color: #f2dede;
            color: #a94442;
        }
        .table-actions {
            display: flex;
            gap: 5px;
        }
        .action-icon {
            font-size: 1.2rem;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1><i class='bx bx-gift'></i> Administration des codes promo</h1>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="promo-grid">
            <div class="promo-form">
                <h2><?php echo $edit_mode ? 'Modifier le code promo' : 'Ajouter un nouveau code promo'; ?></h2>
                
                <form method="POST" action="">
                    <?php if ($edit_mode): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $edit_data['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="<?php echo $edit_mode ? 'edit_code' : 'code'; ?>">Code promo</label>
                        <input type="text" id="<?php echo $edit_mode ? 'edit_code' : 'code'; ?>" 
                               name="<?php echo $edit_mode ? 'edit_code' : 'code'; ?>" 
                               class="form-control" 
                               placeholder="ex: SUMMER25" 
                               value="<?php echo $edit_mode ? htmlspecialchars($edit_data['code']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="<?php echo $edit_mode ? 'edit_reduction' : 'reduction'; ?>">Réduction (%)</label>
                        <input type="number" id="<?php echo $edit_mode ? 'edit_reduction' : 'reduction'; ?>" 
                               name="<?php echo $edit_mode ? 'edit_reduction' : 'reduction'; ?>" 
                               class="form-control" 
                               placeholder="ex: 10" 
                               min="0.01" max="100" step="0.01" 
                               value="<?php echo $edit_mode ? htmlspecialchars($edit_data['reduction']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="<?php echo $edit_mode ? 'edit_date_debut' : 'date_debut'; ?>">Date de début</label>
                        <input type="date" id="<?php echo $edit_mode ? 'edit_date_debut' : 'date_debut'; ?>" 
                               name="<?php echo $edit_mode ? 'edit_date_debut' : 'date_debut'; ?>" 
                               class="form-control" 
                               value="<?php echo $edit_mode ? htmlspecialchars($edit_data['date_debut']) : date('Y-m-d'); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="<?php echo $edit_mode ? 'edit_date_fin' : 'date_fin'; ?>">Date de fin</label>
                        <input type="date" id="<?php echo $edit_mode ? 'edit_date_fin' : 'date_fin'; ?>" 
                               name="<?php echo $edit_mode ? 'edit_date_fin' : 'date_fin'; ?>" 
                               class="form-control" 
                               value="<?php echo $edit_mode ? htmlspecialchars($edit_data['date_fin']) : date('Y-m-d', strtotime('+1 year')); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="<?php echo $edit_mode ? 'edit_description' : 'description'; ?>">Description</label>
                        <textarea id="<?php echo $edit_mode ? 'edit_description' : 'description'; ?>" 
                                  name="<?php echo $edit_mode ? 'edit_description' : 'description'; ?>" 
                                  class="form-control" 
                                  placeholder="Description du code promo"><?php echo $edit_mode ? htmlspecialchars($edit_data['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" 
                                   name="<?php echo $edit_mode ? 'edit_est_actif' : 'est_actif'; ?>" 
                                   <?php echo (!$edit_mode || ($edit_mode && $edit_data['est_actif'])) ? 'checked' : ''; ?>>
                            Actif
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" name="<?php echo $edit_mode ? 'update_promo' : 'add_promo'; ?>" class="btn btn-primary">
                            <i class='bx <?php echo $edit_mode ? 'bx-edit' : 'bx-plus'; ?> action-icon'></i>
                            <?php echo $edit_mode ? 'Mettre à jour' : 'Ajouter'; ?>
                        </button>
                        
                        <?php if ($edit_mode): ?>
                            <a href="admin_codes_promo.php" class="btn btn-warning">
                                <i class='bx bx-x action-icon'></i>Annuler
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <div>
                <h2>Liste des codes promo</h2>
                
                <?php if (empty($codes_promo)): ?>
                    <p>Aucun code promo n'a été créé.</p>
                <?php else: ?>
                    <table class="promo-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Réduction</th>
                                <th>Validité</th>
                                <th>Description</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($codes_promo as $promo): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($promo['code']); ?></td>
                                    <td><?php echo htmlspecialchars($promo['reduction']); ?>%</td>
                                    <td>
                                        <?php 
                                            echo date('d/m/Y', strtotime($promo['date_debut'])) . ' → ' . date('d/m/Y', strtotime($promo['date_fin']));
                                            
                                            // Vérifier si le code est encore valide
                                            $aujourd_hui = date('Y-m-d');
                                            $est_expire = ($aujourd_hui > $promo['date_fin']);
                                            $pas_encore_actif = ($aujourd_hui < $promo['date_debut']);
                                            
                                            if ($est_expire) {
                                                echo ' <span class="status-inactive">Expiré</span>';
                                            } elseif ($pas_encore_actif) {
                                                echo ' <span class="status-inactive">À venir</span>';
                                            }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($promo['description']); ?></td>
                                    <td>
                                        <?php if ($promo['est_actif']): ?>
                                            <span class="status-active">Actif</span>
                                        <?php else: ?>
                                            <span class="status-inactive">Inactif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="table-actions">
                                        <a href="admin_codes_promo.php?edit=<?php echo $promo['id']; ?>" class="btn btn-info">
                                            <i class='bx bx-edit'></i>
                                        </a>
                                        <a href="admin_codes_promo.php?toggle=<?php echo $promo['id']; ?>" 
                                           class="btn <?php echo $promo['est_actif'] ? 'btn-warning' : 'btn-primary'; ?>"
                                           title="<?php echo $promo['est_actif'] ? 'Désactiver' : 'Activer'; ?>">
                                            <i class='bx <?php echo $promo['est_actif'] ? 'bx-power-off' : 'bx-power-on'; ?>'></i>
                                        </a>
                                        <a href="admin_codes_promo.php?delete=<?php echo $promo['id']; ?>" 
                                           class="btn btn-danger" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce code promo?');">
                                            <i class='bx bx-trash'></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        
        <p style="margin-top: 20px;">
            <a href="index.php" class="btn btn-info">
                <i class='bx bx-arrow-back action-icon'></i>Retour à l'accueil
            </a>
            <a href="admin_prix.php" class="btn btn-info">
                <i class='bx bx-euro action-icon'></i>Gestion des prix
            </a>
        </p>
    </div>
</body>
</html>
