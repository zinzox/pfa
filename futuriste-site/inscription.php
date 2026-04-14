<?php
require_once 'config.php';

date_default_timezone_set('Africa/Tunis');

// Vérifier si c'est une requête POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupérer les données du formulaire
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $niveau = trim($_POST['niveau'] ?? '');
    $filiere = trim($_POST['filiere'] ?? '');
    $mot_de_passe = trim($_POST['mot_de_passe'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $accepte = isset($_POST['accepte']) ? 1 : 0;
    
    // Validation des données
    $erreurs = [];
    
    if (empty($prenom)) {
        $erreurs[] = "Le prénom est requis";
    }
    
    if (empty($nom)) {
        $erreurs[] = "Le nom est requis";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Email invalide";
    }
    
    // Vérifier si l'email existe déjà
    $check_email = "SELECT id FROM utilisateurs WHERE email = ?";
    $stmt_check = $conn->prepare($check_email);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows > 0) {
        $erreurs[] = "Cet email est déjà utilisé";
    }
    $stmt_check->close();
    
    if (empty($telephone)) {
        $erreurs[] = "Le téléphone est requis";
    }
    
    if (empty($niveau)) {
        $erreurs[] = "Veuillez choisir un niveau";
    }
    
    if (empty($filiere)) {
        $erreurs[] = "Veuillez choisir une filière";
    }
    
    if (empty($mot_de_passe)) {
        $erreurs[] = "Le mot de passe est requis";
    } elseif (strlen($mot_de_passe) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au minimum 8 caractères";
    }
    
    if (!$accepte) {
        $erreurs[] = "Vous devez accepter les conditions d'utilisation";
    }
    
    // S'il n'y a pas d'erreurs, ajouter l'utilisateur à la BD
    if (empty($erreurs)) {
        
        // Hasher le mot de passe de manière sécurisée
        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        
        // Préparer la requête d'insertion
        $sql_insert = "INSERT INTO utilisateurs (prenom, nom, email, telephone, niveau, filiere, mot_de_passe, bio, accepte_conditions) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt_insert = $conn->prepare($sql_insert);
        
        if (!$stmt_insert) {
            $erreurs[] = "Erreur de préparation: " . $conn->error;
        } else {
            // Binder les paramètres
            $stmt_insert->bind_param(
                "ssssssssi",
                $prenom,
                $nom,
                $email,
                $telephone,
                $niveau,
                $filiere,
                $mot_de_passe_hash,
                $bio,
                $accepte
            );
            
            // Exécuter la requête
            if ($stmt_insert->execute()) {
                $succes = true;
                $message_succes = "Inscription réussie! Bienvenue dans SkillSwap!";
                
                // Stocker les infos en session
                session_start();
                $_SESSION['utilisateur'] = [
                    'id' => $conn->insert_id,
                    'email' => $email,
                    'prenom' => $prenom,
                    'nom' => $nom
                ];
                
            } else {
                $erreurs[] = "Erreur lors de l'inscription: " . $stmt_insert->error;
            }
            
            $stmt_insert->close();
        }
    }
    
    // Rediriger avec ou sans succès
    if (!empty($erreurs)) {
        $_SESSION['erreurs'] = $erreurs;
        $_SESSION['form_data'] = $_POST;
        header('Location: inscription.html');
    } else {
        $_SESSION['succes'] = $message_succes;
        header('Location: inscription.html?success=1');
    }
    exit();
}

// Si accès direct sans POST
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
</head>
<body>
    <h1>Accès refusé</h1>
    <p>Cette page doit être appelée via un formulaire POST.</p>
    <a href="inscription.html">Retour au formulaire d'inscription</a>
</body>
</html>
