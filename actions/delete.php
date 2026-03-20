<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
requireLogin();

if(isset($_GET['id'])) {
    $db = new Database();
    $failure = $db->getFailure($_GET['id']);
    if($failure && $failure['file_path']) {
        $filePath = '../' . $failure['file_path'];
        if(file_exists($filePath)) unlink($filePath);
    }
    $db->deleteFailure($_GET['id']);
}
header('Location: ../dashboard.php?deleted=1');
exit;
?>