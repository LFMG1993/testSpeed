<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// This script just needs to exist and accept POST data.
// We don't need to save the uploaded data, just receive it.
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Responde con un 200 OK para confirmar la recepción.
http_response_code(200);
