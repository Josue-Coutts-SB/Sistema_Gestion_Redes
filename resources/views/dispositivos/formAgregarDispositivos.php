<?php
$tituloPagina = $titulo ?? 'Agregar Dispositivo - Sistema de Gestión de Redes';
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

                    <form id="formAgregarDispositivo" class="device-form-grid">

                        <!-- COLUMNA IZQUIERDA (Campos principales) -->
                        <div class="form-col-left">

                            <!-- Fila 1: Nombre e IP -->
                            <div class="form-row-2">
                                <div class="input-group">
                                    <label for="nombre">Nombre del dispositivo *</label>
                                    <input type="text" id="nombre" placeholder="Ej. Router principal" required>
                                </div>

                                <div class="input-group">
                                    <label for="ip">Dirección IP *</label>
                                    <input type="text" id="ip" placeholder="Ej. 192.168.1.1" required>
                                    <small class="help-text">Mantén una dirección IPv4 válida.</small>
                                </div>
                            </div>

                            <!-- Fila 2: Tipo de dispositivo (Tarjetas seleccionables) -->
                            <div class="input-group">
                                <label>Tipo de dispositivo *</label>
                                <div class="type-selector-grid">

                                    <label class="type-option">
                                        <input type="radio" name="tipo" value="router" checked>
                                        <div class="type-box">
                                            <i class="fa-solid fa-wifi icon-blue"></i>
                                            <span>Router</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" name="tipo" value="switch">
                                        <div class="type-box">
                                            <i class="fa-solid fa-network-wired icon-purple"></i>
                                            <span>Switch</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" name="tipo" value="ap">
                                        <div class="type-box">
                                            <i class="fa-solid fa-tower-broadcast icon-green"></i>
                                            <span>Punto de acceso</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                    <label class="type-option">
                                        <input type="radio" name="tipo" value="pc">
                                        <div class="type-box">
                                            <i class="fa-solid fa-desktop icon-purple"></i>
                                            <span>Computadora</span>
                                            <span class="radio-circle"></span>
                                        </div>
                                    </label>

                                </div>
                                <small class="help-text">Selecciona el tipo de equipo que vas a añadir.</small>
                            </div>

                            <!-- Fila 3: Ubicación (Requerimiento de tu incremento) -->
                            <div class="input-group">
                                <label for="ubicacion">Ubicación / Área *</label>
                                <input type="text" id="ubicacion" placeholder="Ej. Rack Principal - Piso 1" required>
                            </div>

                            <!-- Fila 4: Descripción con contador -->
                            <div class="input-group">
                                <label for="descripcion">Descripción <span class="optional-tag">(opcional)</span></label>
                                <textarea id="descripcion" rows="3" maxlength="250" placeholder="Describe la función, ubicación o características del dispositivo."></textarea>
                                <div class="char-counter">
                                    <span id="contadorCaracteres">0</span> / 250 caracteres
                                </div>
                            </div>

                        </div>

                        <!-- COLUMNA DERECHA (Imagen y Estado inicial) -->
                        <div class="form-col-right">

                            <!-- Caja de subida de imagen -->
                            <div class="input-group">
                                <label>Imagen del dispositivo <span class="optional-tag">(opcional)</span></label>
                                <div class="upload-dropzone" id="dropzoneImagen">
                                    <img id="previewImagen" src="" alt="Vista previa" style="display: none;">
                                    <div class="upload-placeholder" id="placeholderImagen">
                                        <div class="upload-icon-box">
                                            <i class="fa-regular fa-image"></i>
                                        </div>
                                        <p>Arrastra una imagen aquí o</p>
                                        <button type="button" class="btn-select-img" id="btnSeleccionarImg">Seleccionar imagen</button>
                                        <small>JPG o PNG, máximo 5 MB</small>
                                    </div>
                                    <input type="file" id="inputImagen" accept="image/png, image/jpeg" hidden>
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
                                <a href="<?= $urlDispositivos ?>" class="btn-volver">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    <span>Volver</span>
                                </a>
                                <button type="button" class="btn-guardar-dispositivo">
                                    Guardar dispositivo
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

    </main>
</div>
</div>
</body>

</html>