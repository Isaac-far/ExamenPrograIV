<?php
$pageTitle = 'BusTrails CA — Registrarse';
require_once '../config/header.php';
require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $pasaporte = trim($_POST['pasaporte'] ?? '');
    $nacion = trim($_POST['nacionalidad'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $tarjeta = trim($_POST['tarjeta'] ?? '');
    $ccv = trim($_POST['ccv'] ?? '');
    $venc = trim($_POST['fecha_vencimiento'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    // Validaciones básicas
    if (!$nombre || !$apellidos || !$pasaporte || !$nacion || !$correo || !$telefono || !$tarjeta || !$ccv || !$venc || !$pass) {
        $error = 'Todos los campos son obligatorios.';
    } elseif ($pass !== $pass2) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (strlen($pass) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        $db = getDB();
        // Verificar duplicados
        $stmt = $db->prepare("SELECT id FROM usuarios WHERE correo = ? OR pasaporte = ?");
        $stmt->bind_param('ss', $correo, $pasaporte);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Ya existe una cuenta con ese correo o pasaporte.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $ins  = $db->prepare("INSERT INTO usuarios (nombre, apellidos, pasaporte, nacionalidad, correo, telefono, tarjeta, ccv, fecha_vencimiento, password) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $ins->bind_param('ssssssssss', $nombre, $apellidos, $pasaporte, $nacion, $correo, $telefono, $tarjeta, $ccv, $venc, $hash);

            if ($ins->execute()) {
                $success = '¡Cuenta creada! Ya podés iniciar sesión.';
            } else {
                $error = 'Error al crear la cuenta. Intenta de nuevo.';
            }
        }
    }
}
?>

<section style="padding:3rem 1rem;background:#f4f4f4;min-height:80vh;display:flex;align-items:center;">
    <div class="form-container" style="max-width:680px;width:100%;">
        <p class="form-title">Crear Cuenta</p>
        <p class="form-sub">Registrate para comprar tus pasajes de bus</p>

        <?php if ($error): ?><div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?> <a href="login.php">Iniciar sesión →</a></div><?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nombre *</label>
                    <input type="text" name="nombre" placeholder="Carlos" required value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Apellidos *</label>
                    <input type="text" name="apellidos" placeholder="Rodríguez Mora" required value="<?= htmlspecialchars($_POST['apellidos'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Pasaporte *</label>
                    <input type="text" name="pasaporte" placeholder="CR123456" required value="<?= htmlspecialchars($_POST['pasaporte'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Nacionalidad *</label>
                    <select name="nacionalidad" required>
                        <option value="">Seleccionar...</option>
                        <?php
                        $paises = ['Costarricense','Guatemalteca','Salvadoreña','Hondureña','Nicaragüense','Panameña','Otra'];
                        foreach ($paises as $p) {
                            $sel = (($_POST['nacionalidad'] ?? '') === $p) ? 'selected' : '';
                            echo "<option value=\"$p\" $sel>$p</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group form-span">
                    <label>Correo Electrónico *</label>
                    <input type="email" name="correo" placeholder="tu@correo.com" required value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Teléfono *</label>
                    <input type="tel" name="telefono" placeholder="88001234" required value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Número de Tarjeta *</label>
                    <input type="text" name="tarjeta" placeholder="4111 1111 1111 1111" maxlength="19" required value="<?= htmlspecialchars($_POST['tarjeta'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>CCV *</label>
                    <input type="text" name="ccv" placeholder="123" maxlength="4" required value="<?= htmlspecialchars($_POST['ccv'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Fecha Vencimiento *</label>
                    <input type="date" name="fecha_vencimiento" required value="<?= htmlspecialchars($_POST['fecha_vencimiento'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Contraseña *</label>
                    <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>
                </div>
                <div class="form-group">
                    <label>Confirmar Contraseña *</label>
                    <input type="password" name="password2" placeholder="Repetir contraseña" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top:.5rem">Crear cuenta</button>
        </form>
        <p style="text-align:center;margin-top:1.2rem;font-size:.9rem;color:var(--muted)">¿Ya tenés cuenta? <a href="login.php" style="color:var(--primary);font-weight:600">Iniciá sesión</a></p>
    </div>
</section>

<?php require_once '../config/footer.php'; ?>
