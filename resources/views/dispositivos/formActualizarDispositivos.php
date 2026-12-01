<?php
$tituloPagina = $titulo ?? 'Actualizar Dispositivo - Sistema de Gestión de Redes';
$paginaActual = 'dispositivos';
$hojaEstilo = 'formulario_dispositivo.css';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="main-wrapper">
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

            <!-- Valores de ejemplo para mostrar el formulario; no se leen ni guardan datos. -->
            <form id="formActualizarDispositivo" class="device-form-grid">
                <div class="form-col-left">
                    <div class="form-row-2">
                        <div class="input-group">
                            <label for="nombre">Nombre del dispositivo *</label>
                            <input type="text" id="nombre" name="nombre" value="Router principal" required>
                        </div>

                        <div class="input-group">
                            <label for="ip">Dirección IP *</label>
                            <input type="text" id="ip" name="ip" value="192.168.1.1" required>
                            <small class="help-text">Ingresa una dirección IPv4 válida.</small>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Tipo de dispositivo *</label>
                        <div class="type-selector-grid">
                            <label class="type-option">
                                <input type="radio" name="tipo" value="router" checked>
                                <span class="type-box">
                                    <i class="fa-solid fa-wifi icon-blue" aria-hidden="true"></i>
                                    <span>Router</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>

                            <label class="type-option">
                                <input type="radio" name="tipo" value="switch">
                                <span class="type-box">
                                    <i class="fa-solid fa-network-wired icon-purple" aria-hidden="true"></i>
                                    <span>Switch</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>

                            <label class="type-option">
                                <input type="radio" name="tipo" value="ap">
                                <span class="type-box">
                                    <i class="fa-solid fa-tower-broadcast icon-green" aria-hidden="true"></i>
                                    <span>Punto de acceso</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>

                            <label class="type-option">
                                <input type="radio" name="tipo" value="pc">
                                <span class="type-box">
                                    <i class="fa-solid fa-desktop icon-purple" aria-hidden="true"></i>
                                    <span>Computadora</span>
                                    <span class="radio-circle"></span>
                                </span>
                            </label>
                        </div>
                        <small class="help-text">Selecciona el tipo de equipo que vas a actualizar.</small>
                    </div>

                    <div class="input-group">
                        <label for="ubicacion">Ubicación / Área *</label>
                        <input type="text" id="ubicacion" name="ubicacion" value="Rack Principal - Piso 1" required>
                    </div>

                    <div class="input-group">
                        <label for="descripcion">Descripción <span class="optional-tag">(opcional)</span></label>
                        <textarea id="descripcion" name="descripcion" rows="3" maxlength="250">Enrutador central de la red. Gestiona el acceso a internet y distribuye el tráfico.</textarea>
                        <div class="char-counter">Ejemplo de descripción · máximo 250 caracteres</div>
                    </div>
                </div>

                <div class="form-col-right">
                    <div class="input-group">
                        <label>Imagen del dispositivo <span class="optional-tag">(opcional)</span></label>
                        <div class="upload-dropzone" id="dropzoneImagen">
                            <div class="upload-placeholder" id="placeholderImagen">
                                <div class="upload-icon-box">
                                    <i class="fa-regular fa-image" aria-hidden="true"></i>
                                </div>
                                <p>Imagen actual de referencia</p>
                                <button type="button" class="btn-select-img">Seleccionar imagen</button>
                                <small>JPG o PNG, máximo 5 MB</small>
                            </div>
                            <input type="file" id="inputImagen" name="imagen" accept="image/png, image/jpeg" hidden>
                        </div>
                    </div>

                    <aside class="status-info-box" aria-label="Estado actual del dispositivo">
                        <span class="status-box-label">Estado actual</span>
                        <div class="status-badge-pending">
                            <span class="dot-orange"></span>
                            <strong>Sin comprobar</strong>
                        </div>
                        <p>El estado se muestra como referencia. Guardar cambios no ejecutará una verificación de conexión.</p>
                    </aside>
                </div>

                <footer class="form-card-footer">
                    <span class="footer-note">Revisa la información antes de guardar los cambios.</span>
                    <div class="footer-buttons">
                        <a href="<?= $urlDispositivos ?>" class="btn-volver">
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                            <span>Volver</span>
                        </a>
                        <button type="button" class="btn-guardar-dispositivo">Guardar cambios</button>
                    </div>
                </footer>
            </form>
        </section>
    </main>
</div>
</div>
</body>
</html>