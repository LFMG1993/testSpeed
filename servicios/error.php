<?php
// Un helper para mostrar mensajes de error de forma elegante
function display_feedback_messages()
{
    $error_messages = [
        'empty_fields' => 'Por favor, complete ambos campos.',
        'invalid_credentials' => 'Usuario o contraseña incorrectos.',
        'db_error' => 'Error en la base de datos. Intente más tarde.',
        'not_logged_in' => 'Debe iniciar sesión para continuar.',
        'permission_denied' => 'No tiene permisos para acceder a esa página.'
    ];

    if (isset($_GET['error']) && array_key_exists($_GET['error'], $error_messages)) {
        $message = htmlspecialchars($error_messages[$_GET['error']]);
        echo "<div class='bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded' role='alert'><p>{$message}</p></div>";
    }

    if (isset($_GET['status']) && $_GET['status'] === 'logout_success') {
        echo "<div class='bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded' role='alert'><p>Sesión cerrada correctamente.</p></div>";
    }
}