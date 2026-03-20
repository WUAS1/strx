<?php
function sendFailureAlert($totalFailures, $failuresList) {
    $to = "castilloemily281@gmail.com";
    $subject = "ALERTA: Se han registrado 5 fallas en el sistema Steritex";
    
    $failuresSummary = "";
    foreach($failuresList as $f) {
        $failuresSummary .= "
            <tr>
                <td style='border:1px solid #ddd; padding:8px'>#{$f['id']}</td>
                <td style='border:1px solid #ddd; padding:8px'>{$f['title']}</td>
                <td style='border:1px solid #ddd; padding:8px'>{$f['type']}</td>
                <td style='border:1px solid #ddd; padding:8px'>{$f['quantity']}</td>
                <td style='border:1px solid #ddd; padding:8px'>{$f['description']}</td>
                <td style='border:1px solid #ddd; padding:8px'>{$f['datetime']}</td>
            </tr>
        ";
    }
    
    $base_url = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'];
    $dashboard_url = $base_url . dirname($_SERVER['SCRIPT_NAME']) . "/dashboard.php";
    
    $message = "
    <html>
    <head>
        <title>Alerta de Fallas Steritex</title>
        <style>
            body { font-family: Arial, sans-serif; }
            .container { max-width: 800px; margin: 0 auto; padding: 20px; }
            .header { background: #8B0000; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
            .alert-number { font-size: 48px; font-weight: bold; color: #8B0000; text-align: center; margin: 20px 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th { background: #8B0000; color: white; padding: 10px; }
            td { border: 1px solid #ddd; padding: 8px; }
            .footer { background: #333; color: white; padding: 10px; text-align: center; border-radius: 0 0 10px 10px; font-size: 12px; }
            .btn { background: #8B0000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>⚠️ Steritex - Alerta de Fallas</h1>
            </div>
            <div class='content'>
                <h2>Alerta Crítica</h2>
                <p>Se ha detectado un total de <strong>{$totalFailures} fallas</strong> registradas en el sistema.</p>
                <div class='alert-number'>{$totalFailures}</div>
                <p>Este es un aviso automático del sistema de monitoreo de producción.</p>
                <p><strong>Fecha y hora del reporte:</strong> " . date('d/m/Y H:i:s') . "</p>
                
                <h3>📋 Detalle de las últimas fallas registradas:</h3>
                 <table>
                    <thead>
                        <tr><th>ID</th><th>Título</th><th>Tipo</th><th>Cantidad</th><th>Descripción</th><th>Fecha/Hora</th>\\
                    </thead>
                    <tbody>
                        {$failuresSummary}
                    </tbody>
                 </table>
                
                <p style='margin-top: 20px; text-align: center;'>
                    <a href='{$dashboard_url}' class='btn'>Ir al Panel de Control</a>
                </p>
            </div>
            <div class='footer'>
                <p>Steritex - Sistema de Gestión de Fallas en Línea de Producción</p>
                <p>Este es un correo automático, por favor no responder.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Steritex System <noreply@" . $_SERVER['HTTP_HOST'] . ">\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    $result = mail($to, $subject, $message, $headers);
    
    if(!$result) {
        error_log("Error al enviar correo de alerta a: " . $to);
    }
    
    return $result;
}
?>