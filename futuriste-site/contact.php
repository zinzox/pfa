<?php
// Configuration
$dossier_messages = __DIR__ . '/messages';
date_default_timezone_set('Africa/Tunis');

// Créer le dossier messages s'il n'existe pas
if (!is_dir($dossier_messages)) {
    mkdir($dossier_messages, 0755, true);
}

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
        
        // Créer le fichier message
        $timestamp = date('Y-m-d_H-i-s');
        $filename = $dossier_messages . '/' . $timestamp . '_' . sanitize_filename($nom) . '.txt';
        
        // Préparer le contenu du fichier
        $contenu = "===== MESSAGE DE CONTACT =====" . PHP_EOL;
        $contenu .= "Date: " . date('Y-m-d H:i:s') . PHP_EOL;
        $contenu .= "================================" . PHP_EOL . PHP_EOL;
        $contenu .= "Nom: " . $nom . PHP_EOL;
        $contenu .= "Email: " . $email . PHP_EOL;
        $contenu .= "Sujet: " . $sujet . PHP_EOL;
        $contenu .= "Service: " . $service . PHP_EOL;
        $contenu .= "Acceptation conditions: " . ($accepte ? 'Oui' : 'Non') . PHP_EOL;
        $contenu .= PHP_EOL;
        $contenu .= "--- MESSAGE ---" . PHP_EOL;
        $contenu .= $message . PHP_EOL;
        $contenu .= PHP_EOL . "================================" . PHP_EOL;
        
        // Enregistrer le fichier
        if (file_put_contents($filename, $contenu)) {
            
            // Envoyer aussi un email (optionnel)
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
            
            // Ne pas envoyer l'email en mode démo (décommentez pour activer)
            // mail($destinataire, $sujet_email, $corps_email, $headers);
            
            $succes = true;
            $message_succes = "Message envoyé avec succès! Nous vous répondrons bientôt.";
        } else {
            $erreurs[] = "Erreur lors de l'enregistrement du message";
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

// Fonction pour nettoyer les noms de fichiers
function sanitize_filename($filename) {
    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $filename);
    return substr($filename, 0, 50);
}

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
