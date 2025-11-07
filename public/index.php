<?php
session_start();
include_once '../servicios/anonimo.php'
?>

<!doctype html>
<html lang="es" class="h-full bg-gray-900 text-white">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Zona ISP - Speed Test</title>
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.png" id="favicon">
    <!-- Enlazamos el CSS generado por Tailwind -->
    <link href="./css/style.css" rel="stylesheet">
</head>

<body class="h-full font-sans flex flex-col">

<header class="p-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-white">Zona ISP - SpeedTest</h1>
    <a href="admin.php" class="text-sm text-gray-400 hover:text-white transition">Área de Administración</a>
</header>

<main class="flex-grow flex flex-col items-center justify-center text-center p-4">
    <!-- Círculo de progreso (Gauge) -->
    <div class="relative w-80 h-64 mb-8">
        <svg class="w-full h-full" viewBox="0 0 120 100">
            <!-- Círculo de fondo -->
            <circle class="text-gray-700" stroke-width="10" cx="50" cy="50" r="40" fill="transparent"></circle>
            <!-- Círculo de progreso (se animará con JS) -->
            <circle id="progress-circle" class="text-indigo-500" stroke-width="10" cx="50" cy="50" r="40"
                    fill="transparent"
                    stroke-linecap="round"
                    transform="rotate(-90 50 50)"
                    style="stroke-dasharray: 251.2; stroke-dashoffset: 251.2;"></circle>
            <!-- Texto en el centro -->
            <g id="speed-text-group" class="transition-transform duration-200 ease-out" transform="scale(1)">
                <text id="speed-text" x="50" y="50" text-anchor="middle" dy=".1em"
                      class="text-1xl font-bold fill-white">0.00
                </text>
                <text id="speed-unit" x="50" y="50" text-anchor="middle" dy="1.6em"
                      class="text-md font-medium fill-white">Mbps
                </text>
            </g>
        </svg>
    </div>

    <!-- Botón de Inicio -->
    <button id="start-test-btn"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-8 rounded-full text-xl transition-transform transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-indigo-300">
        Iniciar Test
    </button>

    <!-- Resultados -->
    <div class="mt-12 w-full max-w-4xl">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <!-- Ping -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-400 text-lg">Latencia <span class="text-xs">(sin carga)</span></p>
                    <p class="text-4xl font-bold"><span id="ping-value">-</span> <span class="text-2xl">ms</span></p>
                </div>
                <div>
                    <p class="text-gray-400 text-lg">Latencia <span class="text-xs">(con carga)</span></p>
                    <p class="text-4xl font-bold"><span id="loaded-ping-value">-</span> <span class="text-2xl">ms</span>
                    </p>
                </div>
            </div>
            <!-- Descarga -->
            <div>
                <p class="text-gray-400 text-lg">Descarga</p>
                <p class="text-4xl font-bold"><span id="download-value">-</span> <span class="text-2xl">Mbps</span></p>
            </div>
            <!-- Subida -->
            <div>
                <p class="text-gray-400 text-lg">Subida</p>
                <p class="text-4xl font-bold"><span id="upload-value">-</span> <span class="text-2xl">Mbps</span></p>
            </div>
        </div>
    </div>
    <!-- Información Adicional -->
    <div id="info-section" class="mt-12 w-full max-w-4xl text-sm text-gray-400 hidden">
        <div class="bg-gray-800/50 rounded-lg p-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <h3 class="font-bold text-white mb-1">Cliente</h3>
                <p id="client-info">Cargando...</p>
            </div>
            <div>
                <h3 class="font-bold text-white mb-1">Servidor</h3>
                <p id="server-info">Cargando...</p>
            </div>
        </div>
    </div>
</main>

<footer class="p-4 text-center text-gray-500 text-sm">
    <p>Servidor proporcionado por zona ISP.</p>
</footer>
</body>
<script src="js/testServer.js"></script>
</html>