<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
requireLogin();

if(isset($_GET['id'])) {
    $db = new Database();
    echo json_encode($db->getFailure($_GET['id']));
}
?>