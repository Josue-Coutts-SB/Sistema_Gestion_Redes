<?php
$paginaActual = 'dispositivos';
include __DIR__ . '/layouts/sidebar.php';
include __DIR__ . '/layouts/header.php';
?>

<main class="page-content" data-device-list>
    <div class="page-heading">
        <div>
            <h1>Dispositivos</h1>
            <p>Administra y consulta los equipos conectados a tu red.</p>
        </div>
        <a class="btn-reference-primary" href="/dispositivos/nuevo">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Nuevo
        </a>
    </div>

    <div class="device-toolbar">
        <div class="input-group device-search">
            <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
            <input id="deviceSearch" class="form-control" type="search" placeholder="Buscar dispositivo" autocomplete="off" aria-label="Buscar dispositivo">
        </div>
        <span id="deviceCount" class="device-count" aria-live="polite">Cargando dispositivos...</span>
    </div>

    <div id="deviceListAlert" class="alert page-alert d-none" role="alert"></div>
    <section id="deviceCardGrid" class="device-grid" aria-label="Lista de dispositivos" aria-live="polite">
        <div class="device-loading">
            <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
            Cargando dispositivos...
        </div>
    </section>
</main>

<div class="modal fade reference-modal" id="deleteDeviceModal" tabindex="-1" aria-labelledby="deleteDeviceTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="deleteDeviceTitle">
                    <i class="bi bi-exclamation-circle text-warning me-2" aria-hidden="true"></i>¿Eliminar dispositivo?
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                Vas a eliminar <strong id="deleteDeviceName">este dispositivo</strong>. Esta acción no se puede deshacer.
                <div id="deleteDeviceAlert" class="alert alert-danger page-alert d-none mt-3 mb-0" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-reference-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="confirmDeleteDevice" class="btn btn-danger-reference">
                    Eliminar dispositivo
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade reference-modal" id="deviceResultModal" tabindex="-1" aria-labelledby="deviceResultTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="deviceResultTitle">Operación completada</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="deviceResultMessage">El dispositivo se eliminó correctamente.</div>
            <div class="modal-footer">
                <button type="button" class="btn-reference-primary" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>
