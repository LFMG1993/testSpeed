<?php
// --- Lógica de Identificación Anónima ---
$cookie_name = 'speedtest_anonymous_id';
$cookie_lifetime = time() + (10 * 365 * 24 * 60 * 60); // 10 años de vida

if (!isset($_COOKIE[$cookie_name])) {
    // Si el usuario no tiene una cookie, le generamos una ID única y la establecemos.
    $anonymous_id = bin2hex(random_bytes(16)); // Genera un string seguro de 32 caracteres
    setcookie($cookie_name, $anonymous_id, $cookie_lifetime, "/");
    $_COOKIE[$cookie_name] = $anonymous_id; // La hacemos disponible para el script actual
}