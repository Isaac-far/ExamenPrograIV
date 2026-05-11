<?php
$pageTitle = 'BusTrails CA — Horarios y Precios';
require_once '../config/header.php';
require_once '../config/db.php';

$db = getDB();
$rutas = $db->query("SELECT * FROM rutas WHERE activo = 1 ORDER BY origen, horario");
?>

<section style="background:linear-gradient(135deg,var(--dark),var(--darkgray));color:var(--white);padding:3rem 2rem;text-align:center;">
    <h1 style="font-size:2rem;font-weight:800;">Horarios y Precios</h1>
    <p style="color:rgba(255,255,255,.7);margin-top:.5rem">Todas nuestras rutas activas entre países centroamericanos</p>
</section>

<section class="section">
    <div style="max-width:900px;margin:0 auto;">
        <!-- Buscador -->
        <div style="margin-bottom:1.5rem;display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
            <input type="text" id="buscarRuta" placeholder="🔍 Buscar ruta (ej: Costa Rica, Guatemala...)"
                onkeyup="filtrarHorarios()"
                style="flex:1;padding:.7rem 1rem;border:1.5px solid #ddd;border-radius:8px;font-size:.95rem;min-width:220px;">
        </div>

        <div class="table-wrapper">
            <table id="tablaHorarios">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Horario</th>
                        <th>Precio (USD)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = $rutas->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge"><?= htmlspecialchars($r['codigo']) ?></span></td>
                        <td>🏳️ <?= htmlspecialchars($r['origen']) ?></td>
                        <td>🏳️ <?= htmlspecialchars($r['destino']) ?></td>
                        <td>⏰ <?= date('g:i A', strtotime($r['horario'])) ?></td>
                        <td style="font-weight:700;color:var(--primary);">$<?= number_format($r['precio'], 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:2rem;background:#fff8f0;border-radius:8px;padding:1.2rem 1.5rem;border-left:4px solid var(--secondary);">
            <strong>Notas importantes:</strong>
            <ul style="margin-top:.5rem;padding-left:1.2rem;color:var(--muted);font-size:.93rem;line-height:1.8;">
                <li>Los tiquetes solo pueden comprarse con un máximo de <strong>7 días de anticipación</strong>.</li>
                <li>Cada usuario puede adquirir un máximo de <strong>5 tiquetes</strong> en total.</li>
                <li>El precio está expresado en <strong>dólares americanos (USD)</strong>.</li>
                <li>Se requiere pasaporte válido para viajar.</li>
            </ul>
        </div>

        <div style="text-align:center;margin-top:2rem;">
            <?php if (isLoggedIn()): ?>
                <a href="compra.php" class="btn btn-primary">Comprar Tiquete Ahora</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Ingresá para comprar</a>
                <a href="register.php" class="btn btn-outline" style="margin-left:.8rem">Crear cuenta</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once '../config/footer.php'; ?>
