<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../servicios/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    exit();
}

$cookie_name = 'speedtest_anonymous_id';

// Validar que los datos y la cookie existan
$data = json_decode(file_get_contents('php://input'), true);
if (!isset($_COOKIE[$cookie_name]) || !$data) {
    http_response_code(400); // Bad Request
    exit();
}

$anonymous_id = $_COOKIE[$cookie_name];
$ping = $data['ping'] ?? null;
$download = $data['download'] ?? null;
$upload = $data['upload'] ?? null;
$loaded_ping = $data['loaded_ping'] ?? null;

// Obtener IP y User Agent para estadísticas
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];

try {
    $conexion = new Conexion();
    $sql = "INSERT INTO test_results (anonymous_user_id, ping_ms, loaded_ping_ms, download_mbps, upload_mbps, ip_address, user_agent) 
                 VALUES (:anonymous_id, :ping, :loaded_ping, :download, :upload, :ip, :user_agent)";

    $stmt = $conexion->prepare($sql);

    $stmt->bindParam(':anonymous_id', $anonymous_id);
    $stmt->bindParam(':ping', $ping);
    $stmt->bindParam(':loaded_ping', $loaded_ping);
    $stmt->bindParam(':download', $download);
    $stmt->bindParam(':upload', $upload);
    $stmt->bindParam(':ip', $ip_address);
    $stmt->bindParam(':user_agent', $user_agent);

    $stmt->execute();

    http_response_code(201); // Created
    echo json_encode(['status' => 'success', 'message' => 'Results saved.']);

} catch (PDOException $e) {
    // En un entorno real, loguear el error en lugar de mostrarlo.
    // error_log($e->getMessage());
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Could not save results.']);
}