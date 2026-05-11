<?php
$pageTitle = 'BusTrails CA — Contacto';
require_once '../config/header.php';

$enviado = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enviado = true;
}
?>

<section style="background:linear-gradient(135deg,var(--dark),var(--darkgray));color:var(--white);padding:3rem 2rem;text-align:center;">
    <h1 style="font-size:2rem;font-weight:800;">Contacto</h1>
    <p style="color:rgba(255,255,255,.7);margin-top:.5rem">Estamos para ayudarte con cualquier consulta</p>
</section>

<section class="section">
    <div class="contact-grid">
        <!-- Info -->
        <div class="contact-info">
            <h3>🚌 BusTrails Centroamérica</h3>
            <p>📍 <strong>Dirección:</strong> Av. Central, Alajuela, Costa Rica</p>
            <p>📞 <strong>Teléfono:</strong> +506 2200-0000</p>
            <p>✉️ <strong>Correo:</strong> info@bustrails.com</p>
            <p>🕐 <strong>Horario de atención:</strong> Lun–Vie, 7 AM – 6 PM</p>

            <div style="margin-top:1.5rem;background:#f9f9f9;border-radius:8px;padding:1.2rem;">
                <h4 style="margin-bottom:.8rem;color:var(--dark);">Terminales principales</h4>
                <p>🇨🇷 Alajuela, Costa Rica — Terminal Central</p>
                <p>🇬🇹 Guatemala City, Guatemala</p>
                <p>🇳🇮 Managua, Nicaragua</p>
                <p>🇵🇦 Ciudad de Panamá, Panamá</p>
                <p>🇸🇻 San Salvador, El Salvador</p>
                <p>🇭🇳 Tegucigalpa, Honduras</p>
            </div>
        </div>

        <!-- Formulario -->
        <div>
            <?php if ($enviado): ?>
                <div class="alert alert-success">¡Mensaje enviado! Te contactaremos pronto.</div>
            <?php endif; ?>
            <div class="form-container" style="max-width:100%">
                <p class="form-title">Envianos un mensaje</p>
                <p class="form-sub">Respondemos en menos de 24 horas hábiles</p>
                <form method="POST">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" placeholder="Tu nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" name="correo" placeholder="tu@correo.com" required>
                    </div>
                    <div class="form-group">
                        <label>Asunto</label>
                        <input type="text" name="asunto" placeholder="¿En qué te podemos ayudar?" required>
                    </div>
                    <div class="form-group">
                        <label>Mensaje</label>
                        <textarea name="mensaje" rows="4" required
                            style="padding:.65rem .9rem;border:1.5px solid #ddd;border-radius:8px;font-size:.95rem;resize:vertical;font-family:inherit;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Enviar mensaje</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once '../config/footer.php'; ?>
