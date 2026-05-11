<?php
// ============================================================
//  session_check.php — incluir en TODAS las páginas protegidas
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(string $redirect = '../public/login.php'): void {
    if (empty($_SESSION['usuario_id'])) {
        header('Location: ' . $redirect);
        exit;
    }
}

function isLoggedIn(): bool {
    return !empty($_SESSION['usuario_id']);
}

function currentUser(): array {
    return $_SESSION['usuario'] ?? [];
}
