<?php
$pageTitle = 'BusTrails CA — Ingresar';
require_once '../config/header.php';
require_once '../config/db.php';

if (isLoggedIn()) {
    header('Location: compra.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $pass   = $_POST['password'] ?? '';

    if (!$correo || !$pass) {
        $error = 'Ingresá tu correo y contraseña.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario']    = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'apellidos'=> $user['apellidos'],
                'correo' => $user['correo'],
            ];
            header('Location: compra.php');
            exit;
        } else {
            $error = 'Correo o contraseña incorrectos.';
        }
    }
}
?>

<section style="padding:4rem 1rem;background:#f4f4f4;min-height:80vh;display:flex;align-items:center;">
    <div class="form-container">
        <p class="form-title">Iniciar Sesión</p>
        <p class="form-sub">Accedé a tu cuenta para comprar tiquetes</p>

        <?php if ($error): ?><div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" placeholder="tu@correo.com" required autofocus value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Tu contraseña" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
        </form>

        <div style="margin-top:1.2rem;padding:1rem;background:#f9f9f9;border-radius:8px;font-size:.85rem;color:var(--muted);">
            <strong>Usuarios de prueba:</strong><br>
            📧 carlos@mail.com | 🔑 password<br>
            📧 sofia@mail.com | 🔑 password
        </div>
        <p style="text-align:center;margin-top:1.2rem;font-size:.9rem;color:var(--muted)">¿No tenés cuenta? <a href="register.php" style="color:var(--primary);font-weight:600">Registrate gratis</a></p>
    </div>
</section>

<?php require_once '../config/footer.php'; ?>
