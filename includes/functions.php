<?php
function escapeHtml($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function formatDate($datetime) {
    if(!$datetime) return '—';
    return str_replace(' ', ' ', substr($datetime, 0, 16));
}

function uploadFile($file, $uploadDir = '../uploads/') {
    if(!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['filename' => null, 'file_path' => null];
    }
    
    $maxSize = 5 * 1024 * 1024;
    if($file['size'] > $maxSize) {
        return ['error' => 'El archivo excede 5MB'];
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf', 'text/plain', 
                     'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if(!in_array($file['type'], $allowedTypes)) {
        return ['error' => 'Tipo de archivo no permitido'];
    }
    
    if(!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    if(move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['filename' => $file['name'], 'file_path' => 'uploads/' . $filename];
    }
    
    return ['error' => 'Error al subir archivo'];
}
?>