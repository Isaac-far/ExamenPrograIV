<?php
$pageTitle = 'BusTrails CA — Comprar Tiquete';
require_once '../config/header.php';
require_once '../config/db.php';

requireLogin();

$db = getDB();
$uid = $_SESSION['usuario_id'];
$error = '';
$success = '';
$tiqueteGenerado = null;

// Contar cuántos tiquetes tiene el usuario
$cntStmt = $db->prepare("SELECT COUNT(*) as total FROM tiquetes WHERE usuario_id = ?");
$cntStmt->bind_param('i', $uid);
$cntStmt->execute();
$total = $cntStmt->get_result()->fetch_assoc()['total'];

// Procesar compra
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($total >= 5) {
        $error = 'Alcanzaste el límite de 5 tiquetes por usuario.';
    } else {
        $ruta_id = (int)($_POST['ruta_id'] ?? 0);
        $fecha_viaje = trim($_POST['fecha_viaje'] ?? '');

        // Validar fecha: hoy hasta 7 días adelante
        $hoy = new DateTime();
        $max = (new DateTime())->modify('+7 days');
        $fecha = DateTime::createFromFormat('Y-m-d', $fecha_viaje);

        if (!$ruta_id || !$fecha_viaje) {
            $error = 'Seleccioná ruta y fecha.';
        } elseif (!$fecha || $fecha < $hoy->setTime(0,0,0) || $fecha > $max->setTime(23,59,59)) {
            $error = 'La fecha debe ser entre hoy y los próximos 7 días.';
        } else {
            // Obtener precio de la ruta
            $rStmt = $db->prepare("SELECT * FROM rutas WHERE id = ? AND activo = 1");
            $rStmt->bind_param('i', $ruta_id);
            $rStmt->execute();
            $ruta = $rStmt->get_result()->fetch_assoc();

            if (!$ruta) {
                $error = 'Ruta no válida.';
            } else {
                // Generar código único
                $codigo = strtoupper('BT-' . date('ymd') . '-' . substr(md5(uniqid(mt_rand(), true)), 0, 6));

                $ins = $db->prepare("INSERT INTO tiquetes (usuario_id, ruta_id, fecha_viaje, codigo_tiquete, monto) VALUES (?,?,?,?,?)");
                $ins->bind_param('iissd', $uid, $ruta_id, $fecha_viaje, $codigo, $ruta['precio']);

                if ($ins->execute()) {
                    $tiquete_id = $db->insert_id;
                    $total++;
                    $success = 'Tiquete comprado con éxito.';
                    $tiqueteGenerado = [
                        'id' => $tiquete_id,
                        'codigo' => $codigo,
                        'origen' => $ruta['origen'],
                        'destino' => $ruta['destino'],
                        'codigo_ruta' => $ruta['codigo'],
                        'horario' => $ruta['horario'],
                        'precio' => $ruta['precio'],
                        'fecha_viaje' => $fecha_viaje,
                    ];
                } else {
                    $error = 'No se pudo procesar la compra. Intenta de nuevo.';
                }
            }
        }
    }
}

// Cargar rutas
$rutas = $db->query("SELECT * FROM rutas WHERE activo = 1 ORDER BY origen, horario");

// Fechas disponibles (hoy + 7 días)
$fechaMin = date('Y-m-d');
$fechaMax = date('Y-m-d', strtotime('+7 days'));

$user = currentUser();
?>

<div class="dashboard-header">
    <h1>Comprar Tiquete</h1>
    <p>Hola, <strong><?= htmlspecialchars($user['nombre']) ?></strong> — Tiquetes comprados: <?= $total ?>/5</p>
</div>

<section class="section">
    <div class="compra-wrapper">

        <?php if ($tiqueteGenerado): ?>
        <!-- Confirmación de compra -->
        <div style="background:#eafaf1;border:2px solid #27ae60;border-radius:12px;padding:1.8rem;margin-bottom:1.5rem;text-align:center;">
            <div style="font-size:3rem;margin-bottom:.5rem;">✅</div>
            <h2 style="color:#1e8449;margin-bottom:.5rem;">¡Compra exitosa!</h2>
            <p style="color:var(--muted);margin-bottom:1.2rem;">Tu tiquete ha sido generado correctamente.</p>

            <div style="background:var(--white);border-radius:8px;padding:1.2rem;margin-bottom:1.2rem;text-align:left;">
                <p style="margin-bottom:.5rem;font-size:.9rem;color:var(--muted);">Código del tiquete:</p>
                <div class="tiquete-code" style="font-size:1.4rem;display:inline-block;"><?= htmlspecialchars($tiqueteGenerado['codigo']) ?></div>
                <hr style="margin:1rem 0;border-color:#eee;">
                <p><strong>Ruta:</strong> <?= htmlspecialchars($tiqueteGenerado['origen']) ?> → <?= htmlspecialchars($tiqueteGenerado['destino']) ?></p>
                <p><strong>Fecha de viaje:</strong> <?= date('d/m/Y', strtotime($tiqueteGenerado['fecha_viaje'])) ?></p>
                <p><strong>Hora de salida:</strong> <?= date('g:i A', strtotime($tiqueteGenerado['horario'])) ?></p>
                <p><strong>Monto pagado:</strong> $<?= number_format($tiqueteGenerado['precio'], 2) ?></p>
            </div>

            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
                <a href="generar-pdf.php?id=<?= $tiqueteGenerado['id'] ?>" target="_blank" class="btn btn-primary">Descargar PDF</a>
                <a href="mis-tiquetes.php" class="btn btn-outline">Ver mis tiquetes</a>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($error): ?><div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div><?php endif; ?>

        <?php if ($total < 5): ?>
        <div class="card">
            <h3 style="margin-bottom:1.2rem;color:var(--dark);">Nueva compra</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Seleccionar Ruta *</label>
                    <select name="ruta_id" required>
                        <option value="">-- Elegí tu ruta --</option>
                        <?php while ($r = $rutas->fetch_assoc()): ?>
                        <option value="<?= $r['id'] ?>" <?= (($_POST['ruta_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['codigo']) ?> — <?= htmlspecialchars($r['origen']) ?> → <?= htmlspecialchars($r['destino']) ?>
                            (<?= date('g:i A', strtotime($r['horario'])) ?>) — $<?= number_format($r['precio'], 2) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Fecha de Viaje * <small style="color:var(--muted)">(máx. 7 días)</small></label>
                    <input type="date" name="fecha_viaje" required
                        min="<?= $fechaMin ?>" max="<?= $fechaMax ?>"
                        value="<?= htmlspecialchars($_POST['fecha_viaje'] ?? $fechaMin) ?>">
                </div>
                <button type="submit" class="btn btn-success btn-block" style="margin-top:.5rem">
                    Confirmar Compra
                </button>
            </form>
        </div>
        <?php else: ?>
        <div class="alert alert-error" style="text-align:center;padding:2rem;">
            Alcanzaste el límite de <strong>5 tiquetes</strong> por usuario.<br>
            <a href="mis-tiquetes.php" style="color:var(--primary);font-weight:600;display:inline-block;margin-top:.5rem">Ver mis tiquetes</a>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once '../config/footer.php'; ?>
