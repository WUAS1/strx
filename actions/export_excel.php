<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
requireLogin();

$db = new Database();
$failures = $db->getAllFailures();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="steritex_report_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Título', 'Tipo', 'Cantidad', 'Descripción', 'Fecha/Hora', 'Archivo']);

foreach($failures as $f) {
    fputcsv($output, [$f['id'], $f['title'], $f['type'], $f['quantity'], $f['description'], $f['datetime'], $f['filename'] ?? '—']);
}
fclose($output);
exit;
?>