<?php
header('Content-Type: application/json');
header("Cache-Control: public, max-age=3600"); // Cache por 1 hora

/**
 * ARCHIVO DE CONFIGURACIÓN DEL SERVIDOR
 *
 * ¡Importante! Tu cliente final deberá editar este archivo para reflejar
 * la ubicación del VPS donde está instalado el script.
 */
$serverInfo = [
    'city' => 'Cúcuta',
    'country' => 'Colombia',
];

echo json_encode($serverInfo);