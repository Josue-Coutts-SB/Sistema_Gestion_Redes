<?php
$tituloPagina = $titulo ?? 'Dispositivos - Sistema de Gestión de Redes';
$paginaActual = 'dispositivos';
include __DIR__ . '/../layouts/sidebar.php';
$urlNuevoDispositivo = htmlspecialchars($basePath . '/dispositivos/nuevo', ENT_QUOTES, 'UTF-8');
$urlEditarDispositivo = htmlspecialchars($basePath . '/dispositivos/editar', ENT_QUOTES, 'UTF-8');
$urlApiDispositivos = htmlspecialchars($basePath . '/api/dispositivos', ENT_QUOTES, 'UTF-8');
?>

<!-- ÁREA PRINCIPAL DERECHA -->
<div class="flex-grow-1 d-flex flex-column">

    <?php include __DIR__ . '/../layouts/header.php'; ?>

            <!-- CONTENIDO PRINCIPAL -->
            <main class="container-fluid p-4">

                <!-- BARRA DE HERRAMIENTAS: BUSCADOR + BOTÓN NUEVO -->
                <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
                    <div class="input-group" style="max-width: 300px;">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 search-input" placeholder="Buscar dispositivo">
                    </div>

                    <a href="<?= $urlNuevoDispositivo ?>" class="btn btn-primary fw-semibold">
                        <i class="fa-solid fa-circle-plus me-1"></i> Nuevo
                    </a>
                </div>

                <!-- CUADRÍCULA DE TARJETAS (CARGADAS DESDE GET /api/dispositivos) -->
                <div class="row g-4" id="listaDispositivos" data-asset-root="<?= $assetRoot ?>" data-edit-url="<?= $urlEditarDispositivo ?>">
                    <div class="col-12">
                        <div class="text-center text-muted py-5">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Cargando dispositivos...
                        </div>
                    </div>
                </div>
            </main>
        </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="<?= $assetRoot ?>/js/main.js"></script>
        <script src="<?= $assetRoot ?>/js/animacion.js"></script>
        <script src="<?= $assetRoot ?>/js/dispositivos.js"></script>
    </body>

    </html>
