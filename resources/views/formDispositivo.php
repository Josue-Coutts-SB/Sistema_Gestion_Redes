<?php
$paginaActual = 'dispositivos';
$formMode = ($formMode ?? 'create') === 'edit' ? 'edit' : 'create';
$deviceId = isset($deviceId) ? (int)$deviceId : 0;
$pageTitle = $formMode === 'edit' ? 'Actualizar dispositivo' : 'Registrar dispositivo';
include __DIR__ . '/layouts/sidebar.php';
include __DIR__ . '/layouts/header.php';
?>

<main class="page-content" data-device-form data-mode="<?= htmlspecialchars($formMode, ENT_QUOTES, 'UTF-8') ?>" data-device-id="<?= $deviceId ?>">
    <div class="page-heading">
        <div>
            <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Modifica los datos del equipo y guarda los cambios para mantener tu red actualizada.</p>
        </div>
    </div>

    <div id="deviceFormAlert" class="alert page-alert d-none" role="alert"></div>

    <section class="form-panel">
        <div class="form-panel__heading">
            <div>
                <h2>Información del dispositivo</h2>
                <p>Revisa y actualiza los datos del equipo seleccionado.</p>
            </div>
            <span class="text-secondary small">* Campos obligatorios</span>
        </div>

        <form id="deviceForm" class="device-form" novalidate>
            <?php if ($formMode === 'edit'): ?>
                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-4">
                        <label class="form-label" for="deviceId">ID del dispositivo</label>
                        <input class="form-control" id="deviceId" name="id" type="text" readonly>
                    </div>
                    <div class="col-12 col-sm-4">
                        <label class="form-label" for="deviceCreatedAt">Fecha de ingreso</label>
                        <input class="form-control" id="deviceCreatedAt" name="created_at" type="text" readonly>
                    </div>
                    <div class="col-12 col-sm-4">
                        <label class="form-label" for="deviceType">Tipo de dispositivo</label>
                        <input class="form-control" id="deviceType" name="tipo" type="text" readonly>
                        <div class="form-help">Este campo no se puede cambiar durante la edición.</div>
                    </div>
                </div>
            <?php endif; ?>

            <h3 class="form-section-title">Datos generales</h3>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="deviceName">Nombre del dispositivo <span class="text-danger">*</span></label>
                    <input class="form-control" id="deviceName" name="nombre" type="text" maxlength="100" placeholder="Ej. Router principal" required>
                    <div class="invalid-feedback">Ingresa el nombre del dispositivo.</div>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="deviceIp">Dirección IP <span class="text-danger">*</span></label>
                    <input class="form-control" id="deviceIp" name="ip" type="text" maxlength="45" placeholder="Ej. 192.168.1.1" required>
                    <div class="invalid-feedback">Ingresa una dirección IPv4 o IPv6 válida.</div>
                </div>
                <?php if ($formMode === 'create'): ?>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="deviceType">Tipo de dispositivo <span class="text-danger">*</span></label>
                        <select class="form-select" id="deviceType" name="tipo" required>
                            <option value="" selected disabled>Selecciona un tipo</option>
                            <option value="router">Router</option>
                            <option value="switch">Switch</option>
                            <option value="access_point">Punto de acceso</option>
                            <option value="servidor">Servidor</option>
                            <option value="computadora">Computadora</option>
                            <option value="Otro">Otro</option>
                        </select>
                        <div class="invalid-feedback">Selecciona el tipo de dispositivo.</div>
                    </div>
                <?php endif; ?>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="deviceMac">Dirección MAC</label>
                    <input class="form-control" id="deviceMac" name="mac" type="text" maxlength="17" placeholder="Ej. 00:1A:2B:3C:4D:5E">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="deviceLocation">Ubicación</label>
                    <input class="form-control" id="deviceLocation" name="ubicacion" type="text" maxlength="100" placeholder="Ej. Sala de servidores">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="deviceState">Estado actual</label>
                    <select class="form-select" id="deviceState" name="estado">
                        <option value="desconocido">Sin comprobar</option>
                        <option value="en_linea">Conectado</option>
                        <option value="fuera_de_linea">Desconectado</option>
                        <option value="advertencia">Advertencia</option>
                    </select>
                </div>
            </div>

            <div class="form-status-note mt-4">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                <span>El estado de conexión se actualiza al comprobar el dispositivo. Los datos se guardan en el sistema de gestión de red.</span>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-reference-secondary" data-cancel-device-form>Volver</button>
                <button type="submit" id="saveDeviceButton" class="btn-reference-primary">
                    <i class="bi bi-check2" aria-hidden="true"></i>
                    <span><?= $formMode === 'edit' ? 'Guardar cambios' : 'Registrar dispositivo' ?></span>
                </button>
            </div>
        </form>
    </section>
</main>

<div class="modal fade reference-modal" id="discardDeviceModal" tabindex="-1" aria-labelledby="discardDeviceTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="discardDeviceTitle">
                    <i class="bi bi-exclamation-circle text-warning me-2" aria-hidden="true"></i>¿Descartar los cambios?
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">Tienes cambios sin guardar. Si sales ahora, perderás la información que modificaste.</div>
            <div class="modal-footer">
                <button type="button" class="btn-reference-secondary" data-bs-dismiss="modal">Seguir editando</button>
                <a class="btn btn-danger-reference" href="/dispositivos">Descartar cambios</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade reference-modal" id="deviceFormResultModal" tabindex="-1" aria-labelledby="deviceFormResultTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="deviceFormResultTitle">Cambios guardados</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="deviceFormResultMessage">El dispositivo se actualizó correctamente.</div>
            <div class="modal-footer">
                <a class="btn-reference-primary" href="/dispositivos">Volver a dispositivos</a>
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
