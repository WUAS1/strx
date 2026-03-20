<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/mailer.php';
require_once 'config/database.php';

requireLogin();

$db = new Database();
$failures = $db->getAllFailures();
$stats = $db->getStats();
$totalFailures = $db->getTotalFailuresCount();

if($totalFailures >= 5 && !$db->wasAlertSentToday('failure_threshold_5')) {
    sendFailureAlert($totalFailures, $failures);
    $db->registerAlert('failure_threshold_5');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Steritex Admin - Panel de Control</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="dash-header">
            <div class="logo-area">
                <h2><i class="fas fa-chalkboard-user"></i> Steritex | <span>Panel Administrador</span></h2>
                <p>Sistema de conteo de unidades (Scrap y Reproceso)</p>
            </div>
            <div class="admin-badge">
                <i class="fas fa-user-shield"></i> Administrador
            </div>
            <a href="logout.php" class="logout-btn"><i class="fas fa-power-off"></i> Cerrar sesión</a>
        </div>

        <div class="kpi-row">
            <div class="card scrap">
                <h3><i class="fas fa-times-circle"></i> Total Scrap</h3>
                <div class="number"><?= $stats['total_scrap'] ?? 0 ?></div>
                <span>unidades</span>
            </div>
            <div class="card reproceso">
                <h3><i class="fas fa-undo-alt"></i> Total Reproceso</h3>
                <div class="number"><?= $stats['total_reproceso'] ?? 0 ?></div>
                <span>unidades</span>
            </div>
            <div class="card registros">
                <h3><i class="fas fa-clipboard-list"></i> Registros Totales</h3>
                <div class="number"><?= $stats['total_registros'] ?? 0 ?></div>
            </div>
        </div>

        <?php if($totalFailures >= 5): ?>
        <div class="alert-critical">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>¡ALERTA CRÍTICA!</strong> Se han registrado <?= $totalFailures ?> fallas en el sistema.
            Se ha enviado una notificación al administrador.
        </div>
        <?php endif; ?>

        <div class="two-col">
            <div class="form-panel">
                <div class="form-title"><i class="fas fa-plus-circle"></i> Nuevo Registro de Avería</div>
                <form action="actions/register.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <div class="input-icon">
                        <label><i class="fas fa-tag"></i> Título de Avería *</label>
                        <input type="text" name="title" placeholder="Ej: Obstrucción de tubería, Falla eléctrica..." required>
                    </div>
                    <div class="input-icon">
                        <label><i class="fas fa-chart-simple"></i> Tipo de Falla</label>
                        <select name="type">
                            <option value="Scrap">Scrap</option>
                            <option value="Reproceso">Reproceso</option>
                        </select>
                    </div>
                    <div class="input-icon">
                        <label><i class="fas fa-cubes"></i> Cantidad (unidades)</label>
                        <input type="number" name="quantity" value="1" min="1" required>
                    </div>
                    <div class="input-icon">
                        <label><i class="fas fa-align-left"></i> Descripción / Motivo</label>
                        <textarea name="description" rows="3" placeholder="Descripción detallada de la avería..."></textarea>
                    </div>
                    <div class="input-icon">
                        <label><i class="fas fa-calendar-alt"></i> Fecha y Hora</label>
                        <input type="datetime-local" name="datetime" id="datetimeInput" required>
                    </div>
                    <div class="input-icon">
                        <label><i class="fas fa-paperclip"></i> Adjuntar imagen o archivo (máx 5MB)</label>
                        <input type="file" name="failure_file" accept="image/*,application/pdf,.txt,.docx">
                        <div class="file-hint">Formatos: JPG, PNG, PDF, DOC, TXT. Tamaño máximo 5MB</div>
                    </div>
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Registrar Avería</button>
                </form>
            </div>

            <div class="history-panel">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 20px;">
                    <div class="form-title" style="margin-bottom: 0;"><i class="fas fa-history"></i> Historial de Registros</div>
                    <div class="export-buttons">
                        <a href="actions/export_excel.php" class="btn-export excel"><i class="fas fa-file-excel"></i> Excel</a>
                        <a href="actions/export_pdf.php" class="btn-export pdf"><i class="fas fa-file-pdf"></i> PDF</a>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Título</th><th>Tipo</th><th>Cantidad</th><th>Motivo/Desc</th><th>Fecha/Hora</th><th>Archivo</th><th>Acciones</th>\\
                        </thead>
                        <tbody>
                            <?php foreach($failures as $f): ?>
                            <tr>
                                <td>#<?= $f['id'] ?></td>
                                <td><strong><?= htmlspecialchars($f['title']) ?></strong></td>
                                <td><span class="badge <?= strtolower($f['type']) ?>"><?= $f['type'] ?></span></td>
                                <td><?= $f['quantity'] ?> uds</td>
                                <td><?= htmlspecialchars(substr($f['description'] ?? '', 0, 40)) ?><?= strlen($f['description'] ?? '') > 40 ? '...' : '' ?></td>
                                <td><?= str_replace(' ', ' ', substr($f['datetime'], 0, 16)) ?></td>
                                <td><?php if($f['file_path']): ?><a href="../<?= $f['file_path'] ?>" target="_blank" class="file-link"><i class="fas fa-paperclip"></i> <?= htmlspecialchars($f['filename']) ?></a><?php else: ?>—<?php endif; ?></td>
                                <td class="action-icons">
                                    <button class="edit-btn" onclick="openEditModal(<?= $f['id'] ?>)" title="Editar"><i class="fas fa-edit"></i></button>
                                    <a href="actions/delete.php?id=<?= $f['id'] ?>" onclick="return confirm('¿Eliminar este registro?')" class="delete-btn" title="Eliminar"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($failures)): ?>
                            <tr><td colspan="8" class="empty-state">No hay registros aún. ¡Agrega tu primera avería!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-edit"></i> Editar Avería</h3>
            <form action="actions/edit.php" method="POST">
                <input type="hidden" name="id" id="editId">
                <label>Título de Avería</label>
                <input type="text" name="title" id="editTitle" required>
                <label>Tipo de Falla</label>
                <select name="type" id="editType">
                    <option>Scrap</option>
                    <option>Reproceso</option>
                </select>
                <label>Cantidad (unidades)</label>
                <input type="number" name="quantity" id="editQty" required>
                <label>Descripción / Motivo</label>
                <textarea name="description" id="editDesc" rows="3"></textarea>
                <label>Fecha y Hora</label>
                <input type="datetime-local" name="datetime" id="editDateTime" required>
                <div style="margin-top: 25px; display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="btn-primary" style="width: auto; padding: 10px 28px;">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const now = new Date();
        const yyyy = now.getFullYear();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');
        const hh = String(now.getHours()).padStart(2, '0');
        const min = String(now.getMinutes()).padStart(2, '0');
        document.getElementById('datetimeInput').value = `${yyyy}-${mm}-${dd}T${hh}:${min}`;
        
        function openEditModal(id) {
            fetch(`actions/get_failure.php?id=${id}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('editId').value = data.id;
                    document.getElementById('editTitle').value = data.title;
                    document.getElementById('editType').value = data.type;
                    document.getElementById('editQty').value = data.quantity;
                    document.getElementById('editDesc').value = data.description || '';
                    let dt = data.datetime ? data.datetime.replace(' ', 'T').slice(0, 16) : '';
                    document.getElementById('editDateTime').value = dt;
                    document.getElementById('editModal').style.display = 'flex';
                });
        }
        
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if(event.target === modal) closeModal();
        }
    </script>
</body>
</html>