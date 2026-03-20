<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
requireLogin();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $datetime = $_POST['datetime'] ?? date('Y-m-d H:i:s');
    $datetime = str_replace('T', ' ', $datetime);
    
    $db->updateFailure($_POST['id'], [
        'title' => $_POST['title'],
        'type' => $_POST['type'],
        'quantity' => intval($_POST['quantity']),
        'description' => $_POST['description'],
        'datetime' => $datetime
    ]);
    header('Location: ../dashboard.php?edited=1');
    exit;
}
?>