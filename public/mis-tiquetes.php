<?php
$pageTitle = 'BusTrails CA — Mis Tiquetes';
require_once '../config/header.php';
require_once '../config/db.php';

requireLogin();

$db  = getDB();
$uid = $_SESSION['usuario_id'];

$stmt = $db->prepare("
    SELECT t.*, r.origen, r.destino, r.codigo AS codigo_ruta, r.horario
    FROM tiquetes t
    JOIN rutas r ON t.ruta_id = r.id
    WHERE t.usuario_id = ?
    ORDER BY t.created_at DESC
");
$stmt->bind_param('i', $uid);
$stmt->execute();
$tiquetes = $stmt->get_result();
$user = currentUser();
?>

<div class="dashboard-header">
    <h1>Mis Tiquetes</h1>
    <p>Bienvenido, <?= htmlspecialchars($user['nombre']) ?></p>
</div>

<section class="section">
    <div style="max-width:900px;margin:0 auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem;">
            <p style="color:var(--muted);">Historial de tiquetes comprados</p>
            <a href="compra.php" class="btn btn-primary">+ Comprar nuevo</a>
        </div>

        <?php if ($tiquetes->num_rows === 0): ?>
        <div style="text-align:center;padding:3rem;background:var(--white);border-radius:12px;box-shadow:var(--shadow);">
            <div style="font-size:3rem;margin-bottom:1rem;">🚌</div>
            <h3>No tenés tiquetes aún</h3>
            <p style="color:var(--muted);margin:.5rem 0 1.2rem">¡Comprá tu primer pasaje!</p>
            <a href="compra.php" class="btn btn-primary">Comprar tiquete</a>
        </div>
        <?php else: ?>
        <div class="tiquete-grid">
            <?php while ($t = $tiquetes->fetch_assoc()): ?>
            <div class="tiquete-item">
                <div class="tiquete-header">
                    <span><?= htmlspecialchars($t['codigo_ruta']) ?></span>
                    <span>$<?= number_format($t['monto'], 2) ?></span>
                </div>
                <div class="tiquete-body">
                    <p><strong>Código:</strong> <span class="tiquete-code"><?= htmlspecialchars($t['codigo_tiquete']) ?></span></p>
                    <p><strong>Ruta:</strong> <?= htmlspecialchars($t['origen']) ?> → <?= htmlspecialchars($t['destino']) ?></p>
                    <p><strong>Fecha de viaje:</strong> <?= date('d/m/Y', strtotime($t['fecha_viaje'])) ?></p>
                    <p><strong>Hora de salida:</strong> <?= date('g:i A', strtotime($t['horario'])) ?></p>
                    <p><strong>Comprado:</strong> <?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></p>
                    <div style="margin-top:1rem;">
                        <a href="generar-pdf.php?id=<?= $t['id'] ?>" target="_blank" class="btn btn-primary" style="font-size:.85rem;padding:.45rem 1rem;">Descargar PDF</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../config/footer.php'; ?>
