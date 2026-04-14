<?php
require_once 'config.php';

// Récupérer tous les messages
$sql = "SELECT id, nom, email, sujet, service, message, DATE_FORMAT(date_creation, '%d/%m/%Y à %H:%i') as date, statut FROM messages ORDER BY date_creation DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Erreur: " . $conn->error);
}

$messages = $result->fetch_all(MYSQLI_ASSOC);
$total = count($messages);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Messages de Contact</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .stats {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            flex: 1;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .messages-grid {
            display: grid;
            gap: 20px;
        }
        
        .message-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 5px solid #667eea;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .message-card:hover {
            transform: translateX(5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .message-info h3 {
            color: #333;
            margin-bottom: 5px;
            font-size: 18px;
        }
        
        .message-meta {
            font-size: 13px;
            color: #666;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .message-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }
        
        .badge-service {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .badge-statut {
            background: #fff3e0;
            color: #f57c00;
        }
        
        .message-content {
            margin: 15px 0;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
            line-height: 1.6;
            color: #333;
        }
        
        .message-footer {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-reply {
            background: #667eea;
            color: white;
            flex: 1;
        }
        
        .btn-reply:hover {
            background: #5568d3;
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
        }
        
        .btn-delete:hover {
            background: #d32f2f;
        }
        
        .empty {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 10px;
            color: #999;
        }
        
        .empty-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .contact-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .link {
            color: #667eea;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
        }
        
        .link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .message-header {
                flex-direction: column;
            }
            
            .stats {
                flex-direction: column;
            }
            
            .message-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📬 Panneau d'Administration - Messages de Contact</h1>
            <p style="color: #666; margin-top: 10px;">Consultez et gérez tous les messages reçus</p>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div class="stat-label">Messages Total</div>
                </div>
            </div>
        </div>
        
        <div class="messages-grid">
            <?php if (empty($messages)): ?>
                <div class="empty">
                    <div class="empty-icon">📭</div>
                    <h2>Aucun message</h2>
                    <p>Aucun message de contact n'a été reçu pour le moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div class="message-info">
                                <h3><?php echo htmlspecialchars($msg['nom']); ?></h3>
                                <div class="message-meta">
                                    <span>📧 <?php echo htmlspecialchars($msg['email']); ?></span>
                                    <span>📅 <?php echo $msg['date']; ?></span>
                                </div>
                            </div>
                            <div>
                                <span class="badge badge-service"><?php echo htmlspecialchars($msg['service']); ?></span>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 10px;">
                            <strong style="color: #667eea;">Sujet:</strong> <?php echo htmlspecialchars($msg['sujet']); ?>
                        </div>
                        
                        <div class="message-content">
                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                        </div>
                        
                        <div class="message-footer">
                            <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo htmlspecialchars($msg['sujet']); ?>" class="btn btn-reply">Répondre par Email</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
