<?php
require_once 'config.php';

// Récupérer tous les utilisateurs
$sql = "SELECT id, prenom, nom, email, telephone, niveau, filiere, DATE_FORMAT(date_inscription, '%d/%m/%Y à %H:%i') as date, statut, bio FROM utilisateurs ORDER BY date_inscription DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Erreur: " . $conn->error);
}

$utilisateurs = $result->fetch_all(MYSQLI_ASSOC);
$total = count($utilisateurs);
$total_today = 0;

$today = date('Y-m-d');
foreach ($utilisateurs as $user) {
    if (strpos($user['date'], date('d/m/Y')) !== false) {
        $total_today++;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Utilisateurs SkillSwap</title>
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
            max-width: 1400px;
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
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        .table-wrapper {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        
        tbody tr:hover {
            background: #f9f9f9;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .user-name {
            font-weight: 600;
            color: #333;
        }
        
        .user-email {
            color: #666;
            font-size: 12px;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        
        .badge-niveau {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .badge-filiere {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        
        .badge-statut {
            background: #e8f5e9;
            color: #388e3c;
        }
        
        .empty {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .actions {
            display: flex;
            gap: 8px;
        }
        
        .btn-small {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-view {
            background: #667eea;
            color: white;
        }
        
        .btn-view:hover {
            background: #5568d3;
        }
        
        .btn-delete {
            background: #f44336;
            color: white;
        }
        
        .btn-delete:hover {
            background: #d32f2f;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: white;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 10px;
            }
            
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.html" class="back-link">← Retour au site</a>
        
        <div class="header">
            <h1>👥 Panneau d'Administration - Utilisateurs SkillSwap</h1>
            <p>Avec succès, consultez et gérez tous les utilisateurs inscrits</p>
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div class="stat-label">Utilisateurs Total</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_today; ?></div>
                    <div class="stat-label">Inscrits Aujourd'hui</div>
                </div>
            </div>
        </div>
        
        <div class="table-wrapper">
            <?php if (empty($utilisateurs)): ?>
                <div class="empty">
                    <div class="empty-icon">👤</div>
                    <h2>Aucun utilisateur</h2>
                    <p>Aucun utilisateur n'a encore été inscrit.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nom Complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Niveau</th>
                            <th>Filière</th>
                            <th>Date d'inscription</th>
                            <th>Statut</th>
                            <th>Bio</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($utilisateurs as $user): ?>
                            <tr>
                                <td>
                                    <div class="user-name"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></div>
                                </td>
                                <td>
                                    <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>" style="color: #667eea; text-decoration: none;">
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($user['telephone']); ?></td>
                                <td>
                                    <span class="badge badge-niveau"><?php echo htmlspecialchars($user['niveau']); ?></span>
                                </td>
                                <td>
                                    <span class="badge badge-filiere"><?php echo htmlspecialchars($user['filiere']); ?></span>
                                </td>
                                <td><?php echo $user['date']; ?></td>
                                <td>
                                    <span class="badge badge-statut"><?php echo htmlspecialchars($user['statut']); ?></span>
                                </td>
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <?php echo htmlspecialchars(substr($user['bio'], 0, 50)) . (strlen($user['bio']) > 50 ? '...' : ''); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
