<?php
session_start();
include_once("con_bdd.php");

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {
    header("Location: connexion.php");
    exit();
}

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $telephone = trim($_POST["telephone"]);
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    
    // Valider les données
    $errors = [];
    
    // Vérifier le mot de passe actuel
    $stmt = $conn->prepare("SELECT mot_de_passe FROM utilisateur WHERE id_utilisateur = ?");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if ($current_password !== $user["mot_de_passe"]) {
            $errors[] = "Le mot de passe actuel est incorrect.";
        }
    } else {
        $errors[] = "Une erreur est survenue. Veuillez réessayer.";
    }
    
    // Vérifier que l'email n'est pas déjà utilisé par un autre utilisateur
    if ($email !== $_SESSION["user_email"]) {
        $stmt = $conn->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = ? AND id_utilisateur != ?");
        $stmt->bind_param("si", $email, $_SESSION["user_id"]);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Cet email est déjà utilisé par un autre utilisateur.";
        }
    }

    // Vérification du format de l'e-mail
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format d'e-mail invalide.";
    }

    // Vérification du téléphone (ex. 10 chiffres français)
    if (!preg_match("/^0[1-9][0-9]{8}$/", $telephone)) {
        $errors[] = "Le numéro de téléphone doit contenir 10 chiffres valides (ex : 0601020304).";
    }

    // Vérification du nouveau mot de passe si renseigné
    if (!empty($new_password)) {
        if (strlen($new_password) < 8) {
            $errors[] = "Le nouveau mot de passe doit contenir au moins 8 caractères.";
        }
        if (!preg_match("/[A-Z]/", $new_password) || !preg_match("/[a-z]/", $new_password) || !preg_match("/[0-9]/", $new_password)) {
            $errors[] = "Le mot de passe doit contenir au moins une majuscule, une minuscule et un chiffre.";
        }
    }

    // Si pas d'erreurs, mettre à jour le profil
    if (empty($errors)) 
    {
        // Préparer la requête de mise à jour
        if (!empty($new_password)) 
        {
            // Mettre à jour le profil avec un nouveau mot de passe
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE utilisateur SET nom = ?, email = ?, num_tel = ?, mot_de_passe = ? WHERE id_utilisateur = ?");
            $stmt->bind_param("ssssi", $nom, $email, $telephone, $hashed_password, $_SESSION["user_id"]);
        }
        else
        {
            // Mettre à jour le profil sans changer le mot de passe
            $stmt = $conn->prepare("UPDATE utilisateur SET nom = ?, email = ?, num_tel = ? WHERE id_utilisateur = ?");
            $stmt->bind_param("sssi", $nom, $email, $telephone, $_SESSION["user_id"]);
        }
        
        if ($stmt->execute()) {
            // Mettre à jour les données de session
            $_SESSION["user_nom"] = $nom;
            $_SESSION["user_email"] = $email;
            $_SESSION["user_tel"] = $telephone;
            
            // Traiter l'image de profil si elle est fournie
            if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] === 0) {
                $allowed = ["jpg" => "image/jpeg", "jpeg" => "image/jpeg", "png" => "image/png"];
                $filename = $_FILES["profile_image"]["name"];
                $filetype = $_FILES["profile_image"]["type"];
                $filesize = $_FILES["profile_image"]["size"];
                
                // Vérifier l'extension
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
                if (!array_key_exists($ext, $allowed)) {
                    $errors[] = "Format de fichier non valide. Seuls JPG et PNG sont acceptés.";
                }
                
                // Vérifier la taille (max 2MB)
                $maxsize = 2 * 1024 * 1024;
                if ($filesize > $maxsize) {
                    $errors[] = "La taille du fichier dépasse la limite autorisée de 2MB.";
                }
                
                // Si le fichier est valide, le stocker
                if (empty($errors)) {
                    // Créer un nom de fichier unique
                    $new_filename = "user_" . $_SESSION["user_id"] . "_" . time() . "." . $ext;
                    $upload_dir = "images/profiles/";
                    
                    // Créer le répertoire s'il n'existe pas
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $destination = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $destination)) {
                        // Mettre à jour l'image de profil dans la base de données
                        $stmt = $conn->prepare("UPDATE utilisateur SET profile_image = ? WHERE id_utilisateur = ?");
                        $stmt->bind_param("si", $new_filename, $_SESSION["user_id"]);
                        $stmt->execute();
                        
                        // Mettre à jour la session
                        $_SESSION["user_image"] = $new_filename;
                    } else {
                        $errors[] = "Un problème est survenu lors de l'upload de l'image.";
                    }
                }
            }
            
            // Rediriger vers le dashboard
            header("Location: dashboard.php?update=success");
            exit();
        } else {
            $errors[] = "Une erreur est survenue lors de la mise à jour du profil.";
        }
    }
    
    // S'il y a des erreurs, les stocker en session et rediriger
    if (!empty($errors)) {
        $_SESSION['update_errors'] = $errors;
        header("Location: test.php?update=error");
        exit();
    }
    
}

// Si on arrive ici sans POST, rediriger vers le dashboard
header("Location: dashboard.php");
exit();
?>