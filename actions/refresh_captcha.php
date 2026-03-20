<?php
session_start();
$captcha = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ0123456789'), 0, 5);
$_SESSION['captcha'] = $captcha;
header('Content-Type: application/json');
echo json_encode(['captcha' => $captcha]);
?>