<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
requireLogin();

$db = new Database();
$failures = $db->getAllFailures();
$stats = $db->getStats();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte Steritex - Fallas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { padding: 40px; background: #F5F0E8; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #B84C3C; padding-bottom: 20px; }
        .header h1 { color: #8B2C1A; }
        .stats { display: flex; gap: 20px; margin: 30px 0; justify-content: center; }
        .stat-card { background: #FFFBF5; border-radius: 20px; padding: 20px 30px; text-align: center; border-bottom: 3px solid; }
        .stat-card.scrap { border-bottom-color: #C96A54; }
        .stat-card.reproceso { border-bottom-color: #E8A46C; }
        .stat-card.total { border-bottom-color: #8B2C1A; }
        .stat-card .number { font-size: 32px; font-weight: bold; color: #8B2C1A; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #D4B8A8; padding: 10px; text-align: left; }
        th { background: #8B2C1A; color: white; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; }
        .badge.scrap { background: #6B2E1A; color: #FFC9B4; }
        .badge.reproceso { background: #8B5A3A; color: #FFE0C9; }
        .footer { margin-top: 30px; text-align: center; color: #6B4E3A; border-top: 1px solid #D4B8A8; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Steritex - Reporte de Fallas</h1>
        <p>Generado: <?= date('d/m/Y H:i:s') ?></p>
    </div>
    
    <div class="stats">
        <div class="stat-card scrap">
            <div class="number"><?= $stats['total_scrap'] ?? 0 ?></div>
            <div>Total Scrap</div>
        </div>
        <div class="stat-card reproceso">
            <div class="number"><?= $stats['total_reproceso'] ?? 0 ?></div>
            <div>Total Reproceso</div>
        </div>
        <div class="stat-card total">
            <div class="number"><?= $stats['total_registros'] ?? 0 ?></div>
            <div>Total Registros</div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr><th>ID</th><th>Título</th><th>Tipo</th><th>Cantidad</th><th>Descripción</th><th>Fecha/Hora</th>\\
        </thead>
        <tbody>
            <?php foreach($failures as $f): ?>
            <tr>
                <td>#<?= $f['id'] ?></td>
                <td><?= htmlspecialchars($f['title']) ?></td>
                <td><span class="badge <?= strtolower($f['type']) ?>"><?= $f['type'] ?></span></td>
                <td><?= $f['quantity'] ?></td>
                <td><?= htmlspecialchars($f['description'] ?? '') ?></td>
                <td><?= $f['datetime'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="footer">
        <p>Steritex - Sistema de Gestión de Fallas en Línea de Producción</p>
    </div>
</body>
</html>