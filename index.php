<?php
session_start();
if(isset($_SESSION['user_logged']) && $_SESSION['user_logged'] === true) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Steritex - Sistema de Fallas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-industry"></i> Steritex</h1>
            <p>Control de Fallas | Línea Producción</p>
        </div>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="error-msg">
                <i class="fas fa-exclamation-circle"></i> Credenciales o captcha incorrectos
            </div>
        <?php endif; ?>
        
        <form method="POST" action="actions/register.php?action=login">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Correo Electrónico</label>
                <input type="email" name="email" placeholder="admin@steritex.com" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-shield-alt"></i> Código de Seguridad</label>
                <div class="captcha-row">
                    <div class="captcha-code" id="captchaCodeDisplay">
                        <?php 
                        $captcha = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ0123456789'), 0, 5);
                        $_SESSION['captcha'] = $captcha;
                        echo $captcha;
                        ?>
                    </div>
                    <button type="button" class="refresh-captcha" onclick="refreshCaptcha()"><i class="fas fa-sync-alt"></i></button>
                </div>
                <input type="text" name="captcha" placeholder="Ingrese el código" autocomplete="off" required>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Ingresar al Sistema</button>
        </form>
    </div>
    
    <script>
        function refreshCaptcha() {
            fetch('actions/refresh_captcha.php')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('captchaCodeDisplay').innerText = data.captcha;
                });
        }
    </script>
</body>
</html>