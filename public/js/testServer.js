document.addEventListener('DOMContentLoaded', () => {
    // --- 1. Selección de Elementos del DOM ---
    const startBtn = document.getElementById('start-test-btn');
    const pingValueEl = document.getElementById('ping-value');
    const downloadValueEl = document.getElementById('download-value');
    const loadedPingValueEl = document.getElementById('loaded-ping-value');
    const uploadValueEl = document.getElementById('upload-value');
    const speedTextEl = document.getElementById('speed-text');
    const progressCircle = document.getElementById('progress-circle');
    const speedUnitEl = document.getElementById('speed-unit');
    const speedTextGroup = document.getElementById('speed-text-group');
    const infoSection = document.getElementById('info-section');
    const circumference = 2 * Math.PI * 40; // 2 * PI * radio
    const clientInfoEl = document.getElementById('client-info');
    const serverInfoEl = document.getElementById('server-info');

    let testInProgress = false;

    // --- 2. Evento Principal: Clic en el Botón ---
    startBtn.addEventListener('click', async () => {
        if (testInProgress) return;
        testInProgress = true;
        startBtn.disabled = true;
        startBtn.textContent = 'Probando...';
        startBtn.classList.add('cursor-not-allowed', 'opacity-75');

        resetUI();
        const results = {};

        // --- FASE 1: PING ---
        updateStatusText('Ping');
        results.ping = await measurePing();
        pingValueEl.textContent = results.ping;

        // --- FASE 2: DESCARGA ---
        updateStatusText('0.00');
        speedUnitEl.textContent = 'Mbps';
        // La función ahora devuelve la velocidad final promedio
        const finalDownloadSpeed = await measureDownloadSpeed(smoothedSpeed => {
            updateStatusText(smoothedSpeed.toFixed(2));
            adjustSpeedTextSize(smoothedSpeed);
            updateProgress(smoothedSpeed, 100); // Animar hasta 100 Mbps como máximo visual
        });
        results.download = finalDownloadSpeed;
        downloadValueEl.textContent = finalDownloadSpeed.toFixed(2);
        // "Fijamos" el resultado principal en la velocidad de descarga final
        updateStatusText(finalDownloadSpeed.toFixed(2));
        adjustSpeedTextSize(finalDownloadSpeed);

        // --- FASE 3: SUBIDA ---
        speedUnitEl.textContent = 'Preparando...';
        await new Promise(resolve => setTimeout(resolve, 500));
        resetProgress();
        speedUnitEl.textContent = 'Mbps';
        updateStatusText('0.00');
        adjustSpeedTextSize(0);

        // Medimos la subida y actualizamos su panel
        // También medimos el ping de carga en paralelo
        const uploadTestPromise = measureUploadSpeed(smoothedSpeed => {
            // Ahora actualizamos tanto el panel de subida como el medidor principal
            updateStatusText(smoothedSpeed.toFixed(2));
            adjustSpeedTextSize(smoothedSpeed);
            uploadValueEl.textContent = smoothedSpeed.toFixed(2);
        });
        const loadedPingPromise = measurePing();
        const [finalUploadSpeed, loadedPing] = await Promise.all([uploadTestPromise, loadedPingPromise]);

        results.upload = finalUploadSpeed;
        results.loaded_ping = loadedPing;
        uploadValueEl.textContent = finalUploadSpeed.toFixed(2);
        loadedPingValueEl.textContent = loadedPing;

        // --- FINALIZACIÓN ---
        startBtn.disabled = false;
        startBtn.textContent = 'Iniciar de Nuevo';
        startBtn.classList.remove('cursor-not-allowed', 'opacity-75');
        speedUnitEl.textContent = 'Test Finalizado';
        infoSection.classList.remove('hidden');
        testInProgress = false;

        // --- FASE 4: GUARDAR RESULTADOS ---
        await saveResults(results);
        // --- FASE 5: OBTENER Y MOSTRAR INFORMACIÓN ADICIONAL ---
        await fetchClientAndServerInfo();
    });

    // --- 3. Funciones de Medición ---
    async function measurePing() {
        const startTime = Date.now();
        try {
            // Se añade un timestamp para evitar que el navegador use una respuesta de caché
            await fetch('api/ping.php?t=' + startTime);
            return Date.now() - startTime;
        } catch (e) {
            return 'N/A';
        }
    }

    async function measureDownloadSpeed(onProgress) {
        const testDuration = 10000; // 10 segundos
        const startTime = Date.now();
        const controller = new AbortController();
        const signal = controller.signal;
        let receivedLength = 0;

        // Inicia un temporizador para abortar la petición después de 10 segundos
        const timeoutId = setTimeout(() => controller.abort(), testDuration);

        try {
            const response = await fetch('api/download.php?t=' + startTime, {signal});
            const reader = response.body.getReader();
            let smoothedSpeed = 0;
            const smoothingFactor = 0.05; // Factor de suavizado (más bajo = más suave)

            while (true) {
                const {done, value} = await reader.read();
                if (done) break;
                receivedLength += value.length;
                // Usamos requestAnimationFrame para una UI más fluida
                requestAnimationFrame(() => {
                    const duration = (Date.now() - startTime) / 1000;
                    if (duration > 0) {
                        const speedBps = receivedLength / duration;
                        const speedMbps = (speedBps * 8) / (1024 * 1024);
                        smoothedSpeed = (speedMbps * smoothingFactor) + (smoothedSpeed * (1 - smoothingFactor));
                        onProgress(smoothedSpeed);
                    }
                });
            }
        } catch (error) {
            // Si el error es un AbortError, es el comportamiento esperado. No hacemos nada.
            if (error.name !== 'AbortError') {
                console.error("Error durante la descarga:", error);
                throw error; // Relanzamos si es un error inesperado
            }
        }

        // Limpia el temporizador si la descarga termina antes (poco probable con el nuevo backend)
        clearTimeout(timeoutId);
        const totalDuration = (Date.now() - startTime) / 1000;
        // Devolvemos la velocidad promedio real, no la suavizada, para mayor precisión en los datos guardados.
        return (receivedLength * 8) / (totalDuration * 1024 * 1024);
    }

    async function measureUploadSpeed(onProgress) {
        const testDuration = 10000; // 10 segundos
        // Aumentamos el tamaño del chunk para asegurar que no se suba todo antes de tiempo en conexiones rápidas
        const dataSize = 1024 * 1024 * 100; // 100MB
        const chunk = new Uint8Array(dataSize).map(() => Math.floor(Math.random() * 256));
        const startTime = Date.now();
        let lastSmoothedSpeed = 0;
        const smoothingFactor = 0.05;

        // Usamos XMLHttpRequest aquí porque su evento 'upload.onprogress' es ideal para esto.
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            let totalUploaded = 0;

            // Inicia un temporizador para abortar la subida después de 10 segundos
            const timeoutId = setTimeout(() => {
                xhr.abort();
            }, testDuration);
            xhr.open('POST', 'api/upload.php?t=' + startTime, true);
            xhr.upload.onprogress = (event) => {
                totalUploaded = event.loaded;
                if (event.lengthComputable) {
                    const duration = (Date.now() - startTime) / 1000;
                    requestAnimationFrame(() => {
                        if (duration > 0) {
                            const speedBps = event.loaded / duration;
                            const speedMbps = (speedBps * 8) / (1024 * 1024);
                            lastSmoothedSpeed = (speedMbps * smoothingFactor) + (lastSmoothedSpeed * (1 - smoothingFactor));
                            onProgress(lastSmoothedSpeed);
                        }
                    });
                }
            };
            xhr.onload = () => {
                // Si la carga se completa antes de tiempo, consideramos la velocidad promedio hasta ese punto.
                clearTimeout(timeoutId);
                const duration = (Date.now() - startTime) / 1000;
                // Evita la división por cero si la prueba es extremadamente corta
                const finalSpeed = duration > 0 ? (totalUploaded * 8) / (duration * 1024 * 1024) : 0;
                resolve(finalSpeed);
            };
            xhr.onerror = () => {
                clearTimeout(timeoutId);
                reject('Error en la subida');
            };
            xhr.onabort = () => {
                clearTimeout(timeoutId);
                const duration = (Date.now() - startTime) / 1000;
                const finalSpeed = duration > 0 ? (totalUploaded * 8) / (duration * 1024 * 1024) : 0;
                resolve(finalSpeed); // Resolvemos con la velocidad promedio real, no la suavizada.
            }; // Maneja el caso de aborto
            xhr.send(chunk);
        });
    }

    async function saveResults(results) {
        try {
            await fetch('api/save-results.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(results)
            });
        } catch (e) {
            console.error("No se pudieron guardar los resultados:", e);
        }
    }

    async function fetchClientAndServerInfo() {
        try {
            // Hacemos ambas peticiones en paralelo para más eficiencia
            const [clientRes, serverRes] = await Promise.all([
                fetch('http://ip-api.com/json/'),
                fetch('api/server-info.php')
            ]);

            if (clientRes.ok) {
                const clientData = await clientRes.json();
                clientInfoEl.textContent = `${clientData.city}, ${clientData.regionName}, ${clientData.country} • ${clientData.isp}`;
            } else {
                clientInfoEl.textContent = 'No se pudo obtener la información del cliente.';
            }

            if (serverRes.ok) {
                const serverData = await serverRes.json();
                serverInfoEl.textContent = `${serverData.city}, ${serverData.country}`;
            }

        } catch (e) {
            console.error("Error al obtener información adicional:", e);
            clientInfoEl.textContent = 'Error de red.';
        }
    }

    // --- 4. Funciones Auxiliares de UI ---
    function resetUI() {
        ['ping-value', 'download-value', 'upload-value', 'loaded-ping-value'].forEach(id => document.getElementById(id).textContent = '-');
        speedUnitEl.textContent = 'Mbps';
        adjustSpeedTextSize(0); // Resetea el tamaño del texto
        progressCircle.style.strokeDashoffset = circumference;
    }

    function updateStatusText(text) {
        speedTextEl.textContent = text;
    }

    function updateProgress(speed, maxSpeed) {
        const percentage = Math.min(speed / maxSpeed, 1);
        progressCircle.style.strokeDashoffset = circumference * (1 - percentage);
    }

    function resetProgress() {
        progressCircle.style.strokeDashoffset = circumference;
    }

    function adjustSpeedTextSize(speed) {
        const speedString = speed.toFixed(0);
        if (speedString.length > 3) { // Empieza a escalar a partir de 4 dígitos (1000+)
            const scale = 1 - (speedString.length - 3) * 0.2;
            speedTextGroup.style.transform = `scale(${Math.max(scale, 0.5)})`;
        } else {
            speedTextGroup.style.transform = 'scale(1)';
        }
    }
});