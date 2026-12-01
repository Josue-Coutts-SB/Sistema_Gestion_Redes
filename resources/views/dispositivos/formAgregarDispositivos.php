<?php
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$viewPathMarker = '/resources/views/';
$viewPathPosition = strpos($scriptName, $viewPathMarker);
if ($viewPathPosition !== false) {
    $appBasePath = substr($scriptName, 0, $viewPathPosition) . '/public';
} else {
    $appBasePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    $appBasePath = $appBasePath === '.' ? '' : $appBasePath;
}
$appBasePath = htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8');
$tituloPagina = 'Agregar Dispositivo - Sistema de Gestión de Redes';
$paginaActual = 'dispositivos';
$hojaEstilo = 'formulario_dispositivo.css';
include __DIR__ . '/../layouts/sidebar.php';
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

                    <form id="formAgregarDispositivo" class="device-form-grid" method="post" novalidate data-api-url="<?= $appBasePath ?>/api/dispositivos" data-list-url="<?= $appBasePath ?>/dispositivos">

                        <!-- COLUMNA IZQUIERDA (Campos principales) -->
                        <div class="form-col-left">

                            <!-- Fila 1: Nombre e IP -->
                            <div class="form-row-2">
                                <div class="input-group">
                                    <label for="nombre">Nombre del dispositivo *</label>
                                    <input type="text" id="nombre" name="nombre" maxlength="100" placeholder="Ej. Router principal" required aria-describedby="nombreError">
                                    <div class="invalid-feedback" id="nombreError">Ingresa el nombre del dispositivo.</div>
                                </div>

                                <div class="input-group">
                                    <label for="ip">Dirección IP *</label>
                                    <input type="text" id="ip" name="ip" maxlength="15" inputmode="decimal" placeholder="Ej. 192.168.1.1" required aria-describedby="ipError">
                                    <small class="help-text">Mantén una dirección IPv4 válida.</small>
                                    <div class="invalid-feedback" id="ipError">Ingresa una dirección IPv4 válida.</div>
                                </div>
                            </div>

                            <!-- Fila 2: Tipo de dispositivo (Tarjetas seleccionables) -->
                            <div class="input-group">
                                <label>Tipo de dispositivo *</label>
                                <div class="type-selector-grid">

                                    <label class="type-option">
                                        <input type="radio" id="tipoRO" name="tipo" value="RO" required>
                                        <div class="type-box">
                                            <i class="fa-solid fa-wifi icon-blue"></i>
                                            <span>Router</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoSW" name="tipo" value="SW">
                                        <div class="type-box">
                                            <i class="fa-solid fa-network-wired icon-purple"></i>
                                            <span>Switch</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoAP" name="tipo" value="AP">
                                        <div class="type-box">
                                            <i class="fa-solid fa-tower-broadcast icon-green"></i>
                                            <span>Punto de acceso</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoPC" name="tipo" value="PC">
                                        <div class="type-box">
                                            <i class="fa-solid fa-desktop icon-purple"></i>
                                            <span>Computadora</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" id="tipoLA" name="tipo" value="LA">
                                        <div class="type-box">
                                            <i class="fa-solid fa-laptop icon-purple"></i>
                                            <span>Laptop</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                </div>
                                <div class="invalid-feedback" id="tipoError">Selecciona un tipo de dispositivo.</div>
                                <small class="help-text">Selecciona el tipo de equipo que vas a añadir.</small>
                            </div>

                            <!-- Fila 3: Ubicación (Requerimiento de tu incremento) -->
                            <div class="input-group">
                                <label for="ubicacion">Ubicación / Área *</label>
                                <input type="text" id="ubicacion" name="ubicacion" maxlength="100" placeholder="Ej. Rack Principal - Piso 1" required aria-describedby="ubicacionError">
                                <div class="invalid-feedback" id="ubicacionError">Ingresa la ubicación del dispositivo.</div>
                            </div>

                            <!-- Fila 4: Descripción con contador -->
                            <div class="input-group">
                                <label for="descripcion">Descripción <span class="optional-tag">(opcional)</span></label>
                                <textarea id="descripcion" name="obs" rows="3" maxlength="250" placeholder="Describe la función, ubicación o características del dispositivo."></textarea>
                                <div class="char-counter">
                                    <span id="contadorCaracteres">0</span> / 250 caracteres
                                </div>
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
                                        <small>JPG o PNG, máximo 5 MB. Solo vista previa local.</small>
                                    </div>
                                    <input type="file" id="inputImagen" name="dis_img" accept="image/png, image/jpeg" hidden>
                                </div>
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
                                <a href="<?= $appBasePath ?>/dispositivos" class="btn-volver">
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