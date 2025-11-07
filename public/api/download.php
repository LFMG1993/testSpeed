<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Ignora si el usuario aborta la conexión, para evitar warnings en los logs de PHP.
ignore_user_abort(true);

// Tamaño del bloque de datos en bytes (1MB)
$chunkSize = 1024 * 1024;

// Genera un bloque de datos aleatorios
$data = random_bytes($chunkSize);

// Envía datos continuamente hasta que el cliente cierre la conexión.
while (true) {
    echo $data;
    flush(); // Fuerza el envío del buffer al cliente
    // Si la conexión se cierra por parte del cliente, el script se detendrá.
    if (connection_status() != CONNECTION_NORMAL) {
        break;
    }
}
