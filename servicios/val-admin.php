<?php
session_start();

/**
 * Este script valida si un usuario tiene una sesión activa y el rol adecuado.
 * Debe ser incluido al inicio de cualquier página protegida.
 */

// Define los roles.
define('ROLE_ADMIN', 1);
define('ROLE_CLIENT', 2);

// 1. Valida si hay una sesión activa.
if (!isset($_SESSION['user_id'])) {
    // Destruimos cualquier dato de sesión corrupto.
    session_destroy();
    // Redirigimos al login. Usar `exit()` es crucial después de un header de redirección.
    header('Location: ../index.php?error=auth');
    exit();
}
// 2. Valida si el rol del usuario en sesión es de Administrador.
if ($_SESSION['role_id'] !== ROLE_ADMIN) {
    // Si no es admin, lo sacamos por seguridad.
    session_destroy();
    header('Location: ../index.php?error=perms');
    exit();
}

