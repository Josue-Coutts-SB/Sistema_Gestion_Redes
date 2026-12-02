<?php
$tituloPagina = $titulo ?? 'Monitoreo - Sistema de Gestión de Redes';
$paginaActual = 'monitoreo';
include __DIR__ . '/../layouts/sidebar.php';
?>

<<<<<<< HEAD
<!-- ÁREA PRINCIPAL DERECHA -->
<div class="flex-grow-1 d-flex flex-column">

    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container-fluid p-4 flex-grow-1" id="vistaMonitoreo" data-asset-root="<?= $assetRoot ?>">

        <!-- TÍTULO + BOTÓN ESCANEAR TODA LA RED -->
        <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
            <div>
                <h1 class="h5 fw-bold mb-1">Monitoreo en Tiempo Real</h1>
                <p class="text-secondary small mb-0">
                    Comprueba la conectividad y la latencia de cada dispositivo de la red.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span id="monitoreoActualizado" class="text-secondary small"></span>
                <button type="button" class="btn btn-primary fw-semibold" id="btnEscanearRed">
                    <i class="fa-solid fa-tower-broadcast me-1"></i> Escanear Toda la Red
                </button>
            </div>
        </div>

        <!-- MENSAJES DE RETORNO DE LA API -->
        <div id="monitoreoAlerta" class="alert d-none mb-3" role="alert" aria-live="polite"></div>

        <!-- TABLA DE MONITOREO (CARGADA DESDE GET /api/dispositivos) -->
        <div class="table-responsive rounded-4 shadow-sm bg-white">
=======
<div class="flex-grow-1 d-flex flex-column">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container-fluid p-4 flex-grow-1">
        <div class="mb-3">
            <h1 class="h5 fw-bold mb-1">Monitoreo</h1>
            <p class="text-secondary small mb-0">
                Revisa el estado de tus dispositivos y accede a acciones rápidas desde una vista clara y organizada.
            </p>
        </div>

        <div class="table-responsive rounded-4 shadow-sm">
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th scope="col" class="py-2">Estado</th>
                        <th scope="col" class="py-2">IP</th>
                        <th scope="col" class="py-2">Área</th>
                        <th scope="col" class="py-2">Nombre del equipo</th>
<<<<<<< HEAD
                        <th scope="col" class="py-2">Latencia (ms)</th>
                        <th scope="col" class="py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody id="cuerpoMonitoreo">
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                            Cargando dispositivos...
                        </td>
                    </tr>
=======
                        <th scope="col" class="py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($fila = 0; $fila < 7; $fila++): ?>
                        <tr>
                            <td class="small text-secondary py-3">
                                <span class="text-primary-emphasis me-1">•</span>Sin datos
                            </td>
                            <td class="text-secondary py-3">—</td>
                            <td class="text-secondary py-3">—</td>
                            <td class="text-secondary py-3">—</td>
                            <td class="text-secondary py-3">—</td>
                        </tr>
                    <?php endfor; ?>
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
                </tbody>
            </table>
        </div>
    </main>
</div>
</div>
<<<<<<< HEAD

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetRoot ?>/js/main.js"></script>
<script src="<?= $assetRoot ?>/js/animacion.js"></script>
<script src="<?= $assetRoot ?>/js/monitoreo.js"></script>
</body>

</html>
=======
</body>
</html>
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
