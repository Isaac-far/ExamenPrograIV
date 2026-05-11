<?php
$pageTitle = 'BusTrails CA — Inicio';
require_once '../config/header.php';
?>

<!-- HERO -->
<section class="hero" id="inicio">
    <div>
        <h1>Viajá por <span>Centroamérica</span><br>con nosotros</h1>
        <p>La forma más cómoda, segura y económica de cruzar fronteras en autobús. Comprá tu tiquete en línea en segundos.</p>
        <div class="hero-btns">
            <a href="horarios.php" class="btn btn-secondary">Ver Horarios</a>
            <?php if (isLoggedIn()): ?>
                <a href="compra.php" class="btn btn-primary">Comprar Tiquete</a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary">Registrarse</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section" id="nosotros">
    <h2 class="section-title">¿Por qué elegirnos?</h2>
    <p class="section-sub">Más de 13 rutas activas en 6 países centroamericanos</p>
    <div class="cards">
        <div class="card">
            <div class="card-icon">🗺️</div>
            <h3>Cobertura Regional</h3>
            <p>Rutas directas entre Costa Rica, Guatemala, El Salvador, Honduras, Nicaragua y Panamá sin transbordos.</p>
        </div>
        <div class="card">
            <div class="card-icon">🎫</div>
            <h3>Tiquete Digital</h3>
            <p>Recibí tu comprobante en PDF al instante con código único. Sin filas, sin papeles.</p>
        </div>
        <div class="card">
            <div class="card-icon">💳</div>
            <h3>Pago Seguro</h3>
            <p>Sistema encriptado para el ingreso de datos de pago. Tu información está protegida.</p>
        </div>
        <div class="card">
            <div class="card-icon">⏰</div>
            <h3>Horarios Fijos</h3>
            <p>Salidas puntuales desde las 3 AM hasta las 8 AM. Planificá tu viaje con certeza.</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section" style="text-align:center; background:#fff;">
    <h2 class="section-title">¿Listo para viajar?</h2>
    <p class="section-sub">Registrate ahora y comprá tu pasaje en menos de 2 minutos</p>
    <?php if (!isLoggedIn()): ?>
        <a href="register.php" class="btn btn-primary" style="font-size:1.05rem;padding:.8rem 2.2rem;">Crear cuenta gratis</a>
    <?php else: ?>
        <a href="compra.php" class="btn btn-primary" style="font-size:1.05rem;padding:.8rem 2.2rem;">Comprar mi tiquete</a>
    <?php endif; ?>
</section>

<?php require_once '../config/footer.php'; ?>
