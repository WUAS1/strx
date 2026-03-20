<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../includes/mailer.php';
require_once '../config/database.php';

session_start();

if(isset($_GET['action']) && $_GET['action'] === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $captcha = strtoupper($_POST['captcha'] ?? '');
    
    if($email === 'admin@steritex.com' && $password === 'steritex123' && $captcha === ($_SESSION['captcha'] ?? '')) {
        $_SESSION['user_logged'] = true;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = 'admin';
        header('Location: ../dashboard.php');
    } else {
        header('Location: ../index.php?error=1');
    }
    exit;
}

requireLogin();

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $db = new Database();
    
    $fileData = uploadFile($_FILES['failure_file'] ?? null);
    
    if(isset($fileData['error'])) {
        header('Location: ../dashboard.php?error=' . urlencode($fileData['error']));
        exit;
    }
    
    $datetime = $_POST['datetime'] ?? date('Y-m-d H:i:s');
    $datetime = str_replace('T', ' ', $datetime);
    
    $result = $db->addFailure([
        'title' => $_POST['title'] ?? '',
        'type' => $_POST['type'] ?? 'Scrap',
        'quantity' => intval($_POST['quantity'] ?? 1),
        'description' => $_POST['description'] ?? '',
        'datetime' => $datetime,
        'filename' => $fileData['filename'],
        'file_path' => $fileData['file_path']
    ]);
    
    $totalFailures = $db->getTotalFailuresCount();
    if($totalFailures >= 5 && !$db->wasAlertSentToday('failure_threshold_5')) {
        $failures = $db->getAllFailures();
        sendFailureAlert($totalFailures, $failures);
        $db->registerAlert('failure_threshold_5');
    }
    
    header('Location: ../dashboard.php?success=1');
    exit;
}
?>