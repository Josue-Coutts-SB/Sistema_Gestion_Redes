<?php
$tituloPagina = $titulo ?? 'Actualizar Dispositivo - Sistema de Gestión de Redes';
$paginaActual = 'dispositivos';
$hojaEstilo = 'formulario_dispositivo.css';
include __DIR__ . '/../layouts/sidebar.php';
$urlApiDispositivos = htmlspecialchars($basePath . '/api/dispositivos', ENT_QUOTES, 'UTF-8');
$deviceId = htmlspecialchars((string)($deviceId ?? ''), ENT_QUOTES, 'UTF-8');
?>

<div class="main-wrapper" id="paginaActualizarDispositivo" data-device-form data-mode="edit"
    data-device-id="<?= $deviceId ?>" data-api-url="<?= $urlApiDispositivos ?>"
    data-list-url="<?= $urlDispositivos ?>">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="main-content">
        <div class="page-title-block">
            <h1>Actualizar dispositivo</h1>
            <p>Revisa los datos del equipo y guarda los cambios cuando termines de actualizarlo.</p>
        </div>

        <section class="form-card-container" aria-labelledby="device-form-title">
            <header class="form-card-header">
                <div>
                    <h2 id="device-form-title">Información del dispositivo</h2>
                    <span>Modifica los datos del equipo que deseas actualizar.</span>
                </div>
                <small class="required-legend">* Campos obligatorios</small>
            </header>

            <div class="card-body p-4">
                <div id="errorActualizarDispositivo" class="alert alert-danger d-none" role="alert"></div>
                <form id="formActualizarDispositivo" class="device-form-grid" novalidate>
                <div class="form-col-left">
                    <div class="form-row-2">
                        <div class="input-group">
                            <label for="dis_id">ID del dispositivo</label>
                            <input type="text" id="dis_id" name="dis_id" maxlength="5" readonly aria-readonly="true">
                        </div>
                        <div class="input-group">
                            <label for="dis_feing">Fecha de ingreso</label>
                            <input type="text" id="dis_feing" name="dis_feing" readonly aria-readonly="true">
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="input-group">
                            <label for="dis_nombre">Nombre del dispositivo *</label>
                            <input type="text" id="dis_nombre" name="dis_nombre" maxlength="100" required>
                        </div>

                        <div class="input-group">
                            <label for="dis_ip">Dirección IP *</label>
                            <input type="text" id="dis_ip" name="dis_ip" maxlength="50" required>
                            <small class="help-text">Ingresa una dirección IPv4 válida.</small>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="dis_mac">Dirección MAC</label>
                        <input type="text" id="dis_mac" name="dis_mac" maxlength="20" placeholder="AA:BB:CC:DD:EE:FF">
                    </div>

                    <div class="input-group">
                        <label for="dis_sisop">Sistema operativo</label>
                        <input type="text" id="dis_sisop" name="dis_sisop" maxlength="100">
                    </div>

                    <div class="input-group">
                        <label for="dis_obs">Observaciones</label>
                        <textarea id="dis_obs" name="dis_obs" rows="3" maxlength="250"></textarea>
                    </div>

                    <div class="input-group">
                        <label>Tipo de dispositivo *</label>
                        <div class="type-selector-grid">
                            <label class="type-option">
                                <input type="radio" name="tipoVisual" value="RO" disabled>
                                <span class="type-box">
                                    <i class="fa-solid fa-wifi icon-blue" aria-hidden="true"></i>
                                    <span>Router</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>

                            <label class="type-option">
                                <input type="radio" name="tipoVisual" value="SW" disabled>
                                <span class="type-box">
                                    <i class="fa-solid fa-network-wired icon-purple" aria-hidden="true"></i>
                                    <span>Switch</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>

                            <label class="type-option">
                                <input type="radio" name="tipoVisual" value="AP" disabled>
                                <span class="type-box">
                                    <i class="fa-solid fa-tower-broadcast icon-green" aria-hidden="true"></i>
                                    <span>Punto de acceso</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>

                            <label class="type-option">
                                <input type="radio" name="tipoVisual" value="PC" disabled>
                                <span class="type-box">
                                    <i class="fa-solid fa-desktop icon-purple" aria-hidden="true"></i>
                                    <span>Computadora</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>

                            <label class="type-option">
                                <input type="radio" name="tipoVisual" value="LA" disabled>
                                <span class="type-box">
                                    <i class="fa-solid fa-laptop icon-purple" aria-hidden="true"></i>
                                    <span>Laptop</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>
                        </div>
                        <small id="tipoActualTexto" class="help-text">El tipo no se puede modificar.</small>
                    </div>

                    <div class="input-group">
                        <label for="dis_ubi">Ubicación / Área *</label>
                        <input type="text" id="dis_ubi" name="dis_ubi" maxlength="100" required>
                    </div>

                    <div class="input-group">
                        <label for="dis_img">Ruta o URL de la imagen</label>
                        <input type="text" id="dis_img" name="dis_img" maxlength="350" placeholder="Ej. assets/dispositivos/router.png">
                        <small class="help-text">Se guarda la referencia; este formulario no sube el archivo.</small>
                    </div>
                </div>

                <div class="form-col-right">
                    <aside class="status-info-box" aria-label="Estado actual del dispositivo">
                        <span class="status-box-label">Estado actual</span>
                        <div class="status-badge-pending" id="estadoActual">
                            <span class="dot-orange"></span>
                            <strong>Cargando...</strong>
                        </div>
                        <p>Este formulario no cambia el estado de conexión del dispositivo.</p>
                    </aside>
                </div>

                <footer class="form-card-footer">
                    <span class="footer-note">Revisa la información antes de guardar los cambios.</span>
                    <div class="footer-buttons">
                        <a href="<?= $urlDispositivos ?>" class="btn-volver" data-cancel-device-form>
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            <span>Volver</span>
                        </a>
                        <button type="submit" id="btnGuardarCambios" class="btn-guardar-dispositivo" disabled>Guardar cambios</button>
                    </div>
                </footer>
                </form>
            </div>
        </section>
    </main>
</div>
</div>

<div class="modal fade" id="modalDescartarCambios" tabindex="-1" aria-labelledby="tituloDescartarCambios" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="tituloDescartarCambios">¿Descartar los cambios?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">Tienes cambios sin guardar. Si sales ahora, se perderán.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Seguir editando</button>
                <a href="<?= $urlDispositivos ?>" class="btn btn-danger">Descartar cambios</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalResultadoActualizacion" tabindex="-1" aria-labelledby="tituloResultadoActualizacion" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="tituloResultadoActualizacion">Cambios guardados</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="mensajeResultadoActualizacion" role="status" aria-live="polite"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetRoot ?>/js/main.js"></script>
<script src="<?= $assetRoot ?>/js/form_actualizar_dispositivo.js"></script>
</body>
</html>
