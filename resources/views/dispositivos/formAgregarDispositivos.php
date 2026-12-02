<?php
$tituloPagina = $titulo ?? 'Agregar Dispositivo - Sistema de Gestión de Redes';
$paginaActual = 'dispositivos';
$hojaEstilo = 'formulario_dispositivo.css';
include __DIR__ . '/../layouts/sidebar.php';
$urlApiDispositivos = htmlspecialchars($basePath . '/api/dispositivos', ENT_QUOTES, 'UTF-8');
?>

<div class="main-wrapper">

    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="main-content">

                <!-- Encabezado de página -->
                <div class="page-title-block">
                    <h1>Agregar dispositivo</h1>
                    <p>Registra un nuevo equipo y mantén organizada la información de tu red.</p>
                </div>

                <!-- Tarjeta principal del formulario -->
                <div class="form-card-container">

                    <div class="form-card-header">
                        <div>
                            <h2>Información del dispositivo</h2>
                            <span>Completa los datos del equipo que deseas registrar.</span>
                        </div>
                        <small class="required-legend">* Campos obligatorios</small>
                    </div>

                    <form id="formAgregarDispositivo" class="device-form-grid" method="post" novalidate data-api-url="<?= $urlApiDispositivos ?>" data-list-url="<?= $urlDispositivos ?>">

                        <!-- COLUMNA IZQUIERDA (Campos principales) -->
                        <div class="form-col-left">

                            <!-- Fila 1: Nombre e IP -->
                            <div class="form-row-2">
                                <div class="input-group">
                                    <label for="dis_nombre">Nombre del dispositivo *</label>
                                    <input type="text" id="dis_nombre" name="dis_nombre" maxlength="100" placeholder="Ej. Router principal" required aria-describedby="dis_nombreError">
                                    <div class="invalid-feedback" id="dis_nombreError">Ingresa el nombre del dispositivo.</div>
                                </div>

                                <div class="input-group">
                                    <label for="dis_ip">Dirección IP *</label>
                                    <input type="text" id="dis_ip" name="dis_ip" maxlength="50" inputmode="decimal" placeholder="Ej. 192.168.1.1" required aria-describedby="dis_ipError">
                                    <small class="help-text">Mantén una dirección IPv4 válida.</small>
                                    <div class="invalid-feedback" id="dis_ipError">Ingresa una dirección IPv4 válida.</div>
                                </div>
                            </div>

                            <!-- Fila 2: Tipo de dispositivo (Tarjetas seleccionables) -->
                            <div class="input-group">
                                <label>Tipo de dispositivo *</label>
                                <div class="type-selector-grid">

                                    <label class="type-option">
                                        <input type="radio" id="tipoRO" name="dis_tipo" value="RO" required>
                                        <div class="type-box">
                                            <i class="fa-solid fa-wifi icon-blue"></i>
                                            <span>Router</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoSW" name="dis_tipo" value="SW">
                                        <div class="type-box">
                                            <i class="fa-solid fa-network-wired icon-purple"></i>
                                            <span>Switch</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoAP" name="dis_tipo" value="AP">
                                        <div class="type-box">
                                            <i class="fa-solid fa-tower-broadcast icon-green"></i>
                                            <span>Punto de acceso</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoPC" name="dis_tipo" value="PC">
                                        <div class="type-box">
                                            <i class="fa-solid fa-desktop icon-purple"></i>
                                            <span>Computadora</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoLA" name="dis_tipo" value="LA">
                                        <div class="type-box">
                                            <i class="fa-solid fa-laptop icon-purple"></i>
                                            <span>Laptop</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                </div>
                                <div class="invalid-feedback" id="dis_tipoError">Selecciona un tipo de dispositivo.</div>
                                <small class="help-text">Selecciona el tipo de equipo que vas a añadir.</small>
                            </div>

                            <!-- Fila 3: Ubicación (Requerimiento de tu incremento) -->
                            <div class="input-group">
                                <label for="dis_ubi">Ubicación / Área *</label>
                                <input type="text" id="dis_ubi" name="dis_ubi" maxlength="100" placeholder="Ej. Rack Principal - Piso 1" required aria-describedby="dis_ubiError">
                                <div class="invalid-feedback" id="dis_ubiError">Ingresa la ubicación del dispositivo.</div>
                            </div>

                            <!-- Fila 4: Descripción con contador -->
                            <div class="input-group">
                                <label for="dis_obs">Descripción <span class="optional-tag">(opcional)</span></label>
                                <textarea id="dis_obs" name="dis_obs" rows="3" maxlength="250" placeholder="Observaciones del dispositivo."></textarea>
                                <div class="char-counter">
                                    <span id="contadorCaracteres">0</span> / 250 caracteres
                                </div>
                                <small class="help-text">Se guardará en el campo <code>dis_obs</code>.</small>
                            </div>

                        </div>

                        <!-- COLUMNA DERECHA (Imagen y Estado inicial) -->
                        <div class="form-col-right">

                            <!-- Caja de subida de imagen -->
                            <div class="input-group">
                                <label for="inputImagen">Imagen del dispositivo <span class="optional-tag">(opcional)</span></label>
                                <div class="upload-dropzone" id="dropzoneImagen">
                                    <img id="previewImagen" src="" alt="Vista previa" style="display: none;">
                                    <div class="upload-placeholder" id="placeholderImagen">
                                        <div class="upload-icon-box">
                                            <i class="fa-regular fa-image"></i>
                                        </div>
                                        <p>Arrastra una imagen aquí o</p>
                                        <button type="button" class="btn-select-img" id="btnSeleccionarImg">Seleccionar imagen</button>
                                        <small>JPG o PNG, máximo 5 MB. La selección solo muestra una vista previa local.</small>
                                    </div>
                                    <input type="file" id="inputImagen" name="archivoImagenLocal" accept="image/png, image/jpeg" hidden>
                                </div>
                                <label for="rutaImagen">Ruta o URL de la imagen</label>
                                <input type="text" id="rutaImagen" name="dis_img" maxlength="350" placeholder="Ej. assets/dispositivos/router.png">
                                <small class="help-text">La BD guarda la referencia en <code>dis_img</code>; no se sube el archivo desde este formulario.</small>
                            </div>

                            <!-- Tarjeta informativa de Estado inicial -->
                            <div class="status-info-box">
                                <span class="status-box-label">Estado inicial</span>
                                <div class="status-badge-pending">
                                    <span class="dot-orange"></span>
                                    <strong>Sin comprobar</strong>
                                </div>
                                <p>
                                    El dispositivo se registrará sin comprobar su conexión. No se ejecutará una verificación al guardar.
                                </p>
                            </div>

                        </div>

                        <!-- PIE DEL FORMULARIO (Ocupa todo el ancho inferior) -->
                        <div class="form-card-footer">
                            <span class="footer-note">Revisa los datos antes de guardar el dispositivo.</span>
                            <div class="footer-buttons">
                                <a href="<?= $urlDispositivos ?>" class="btn-volver">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    <span>Volver</span>
                                </a>
                                <button type="submit" class="btn-guardar-dispositivo">
                                    Guardar dispositivo
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

    </main>
</div>
</div>
<div class="modal fade" id="resultadoRegistro" tabindex="-1" aria-labelledby="resultadoRegistroTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="resultadoRegistroTitulo">Resultado del registro</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="resultadoRegistroMensaje" role="status" aria-live="polite"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="resultadoRegistroAceptar" data-bs-dismiss="modal">Aceptar</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetRoot ?>/js/form_agregar_dispositivo.js"></script>
</body>

</html>
