<?php
// Inclure la configuration de la base de données
require_once 'config.php';

date_default_timezone_set('Africa/Tunis');

// Vérifier si c'est une requête POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupérer les données du formulaire
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $accepte = isset($_POST['accepte']) ? 1 : 0;
    
    // Validation des données
    $erreurs = [];
    
    if (empty($nom)) {
        $erreurs[] = "Le nom est requis";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Email invalide";
    }
    
    if (empty($sujet)) {
        $erreurs[] = "Le sujet est requis";
    }
    
    if (empty($service)) {
        $erreurs[] = "Veuillez choisir un service";
    }
    
    if (empty($message)) {
        $erreurs[] = "Le message est requis";
    }
    
    if (!$accepte) {
        $erreurs[] = "Vous devez accepter les conditions";
    }
    
    // S'il n'y a pas d'erreurs, traiter le message
    if (empty($erreurs)) {
        
        // Préparer la requête SQL
        $sql = "INSERT INTO messages (nom, email, sujet, service, message, accepte) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            $erreurs[] = "Erreur de préparation: " . $conn->error;
        } else {
            // Binder les paramètres
            $stmt->bind_param("sssssi", $nom, $email, $sujet, $service, $message, $accepte);
            
            // Exécuter la requête
            if ($stmt->execute()) {
                $succes = true;
                $message_succes = "Message envoyé avec succès! Nous vous répondrons bientôt.";
                
                // Optionnel: Envoyer un email
                $destinataire = "contact@skillswap.edu";
                $sujet_email = "Nouveau message de contact: " . $sujet;
                $headers = "From: " . $email . "\r\n";
                $headers .= "Reply-To: " . $email . "\r\n";
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
                
                $corps_email = "Nouveau message de contact du formulaire:" . PHP_EOL . PHP_EOL;
                $corps_email .= "Nom: " . $nom . PHP_EOL;
                $corps_email .= "Email: " . $email . PHP_EOL;
                $corps_email .= "Sujet: " . $sujet . PHP_EOL;
                $corps_email .= "Service: " . $service . PHP_EOL;
                $corps_email .= PHP_EOL;
                $corps_email .= "Message:" . PHP_EOL;
                $corps_email .= $message;
                
                // Décommentez la ligne ci-dessous pour activer les emails
                // mail($destinataire, $sujet_email, $corps_email, $headers);
                
            } else {
                $erreurs[] = "Erreur lors de l'enregistrement: " . $stmt->error;
            }
            
            $stmt->close();
        }
    }
    
    // Si c'est une requête AJAX, retourner JSON
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        if (!empty($erreurs)) {
            echo json_encode(['succes' => false, 'messages' => $erreurs]);
        } else {
            echo json_encode(['succes' => true, 'message' => $message_succes]);
        }
        exit();
    }
    
    // Sinon, rediriger vers une page de confirmation
    session_start();
    if (!empty($erreurs)) {
        $_SESSION['erreurs'] = $erreurs;
        $_SESSION['form_data'] = $_POST;
        header('Location: contact.html');
    } else {
        $_SESSION['succes'] = $message_succes;
        header('Location: contact.html?success=1');
    }
    exit();
}

// Fermer la connexion
$conn->close();

// Si accès direct sans POST
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>
</head>
<body>
    <h1>Accès refusé</h1>
    <p>Cette page doit être appelée via un formulaire POST.</p>
    <a href="contact.html">Retour au formulaire de contact</a>
</body>
</html>
