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
$tituloPagina = 'Dispositivos - Sistema de Gestión de Redes';
$paginaActual = 'dispositivos';
include __DIR__ . '/../layouts/sidebar.php';
?>

<!-- ÁREA PRINCIPAL DERECHA -->
<div class="flex-grow-1 d-flex flex-column">

    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container-fluid p-4" data-api-url="<?= $appBasePath ?>/api/dispositivos">

        <!-- BARRA DE HERRAMIENTAS: BUSCADOR + BOTÓN NUEVO -->
        <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" class="form-control border-start-0 search-input" placeholder="Buscar dispositivo">
            </div>

            <a href="<?= $appBasePath ?>/dispositivos/nuevo" class="btn btn-primary fw-semibold">
                <i class="fa-solid fa-circle-plus me-1"></i> Nuevo
            </a>
        </div>

        <section class="mb-4" aria-labelledby="registeredDevicesTitle">
            <h2 class="h5 fw-bold mb-3" id="registeredDevicesTitle">Dispositivos registrados</h2>
            <div class="row g-4" id="registeredDevices" aria-live="polite">
                <p class="text-secondary small mb-0" id="registeredDevicesStatus">Cargando dispositivos registrados...</p>
            </div>
        </section>

        <!-- CUADRÍCULA DE 6 TARJETAS -->
        <div class="row g-4">

            <!-- Tarjeta 1: Router principal -->
            <div class="col-12 col-md-6 col-lg-4 device-card" data-id="1">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 bg-info-subtle text-info d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-wifi"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0 device-name">Router principal</h2>
                            <small class="text-muted d-block">192.168.1.1</small>
                            <small class="text-primary fw-medium"><i class="fa-solid fa-location-dot me-1"></i>Rack Principal - Piso 1</small>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center" style="height: 140px;">
                        <img src="../../../public/assets/img/router-principal.png" alt="Router principal" class="img-fluid h-100 object-fit-cover">
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Enrutador central de la red principal. Gestiona el acceso a Internet y distribuye tráfico entre VLANs.
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="text-success small fw-semibold"><i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i>Conectado</span>
                        <div>
                            <a href="formActualizarDispositivos.php" class="btn btn-sm btn-outline-secondary me-1" title="Editar">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Eliminar">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2: Switch planta baja -->
            <div class="col-12 col-md-6 col-lg-4 device-card" data-id="2">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-network-wired"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0 device-name">Switch planta baja</h2>
                            <small class="text-muted d-block">192.168.1.12</small>
                            <small class="text-primary fw-medium"><i class="fa-solid fa-location-dot me-1"></i>Rack Principal - Piso 1</small>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center" style="height: 140px;">
                        <img src="../../../public/assets/img/switch-planta-baja.png" alt="Switch planta baja" class="img-fluid h-100 object-fit-cover">
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Conmutador de acceso para escritorios y puntos de venta del área comercial.
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="text-warning small fw-semibold"><i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i>Sin comprobar</span>
                        <div>
                            <a href="formActualizarDispositivos.php" class="btn btn-sm btn-outline-secondary me-1" title="Editar">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Eliminar">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 3: AP recepción -->
            <div class="col-12 col-md-6 col-lg-4 device-card" data-id="3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-tower-broadcast"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0 device-name">AP recepción</h2>
                            <small class="text-muted d-block">192.168.1.25</small>
                            <small class="text-primary fw-medium"><i class="fa-solid fa-location-dot me-1"></i>Rack Principal - Piso 1</small>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center" style="height: 140px;">
                        <img src="../../../public/assets/img/ap-recepcion.png" alt="AP recepción" class="img-fluid h-100 object-fit-cover">
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Punto de acceso para visitantes y área de recepción. Autenticación por portal cautivo.
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="text-success small fw-semibold"><i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i>Conectado</span>
                        <div>
                            <a href="formActualizarDispositivos.php" class="btn btn-sm btn-outline-secondary me-1" title="Editar">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Eliminar">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 4: Router sucursal norte -->
            <div class="col-12 col-md-6 col-lg-4 device-card" data-id="4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 bg-info-subtle text-info d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-wifi"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0 device-name">Router sucursal norte</h2>
                            <small class="text-muted d-block">10.1.2.1</small>
                            <small class="text-primary fw-medium"><i class="fa-solid fa-location-dot me-1"></i>Sucursal Norte</small>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center" style="height: 140px;">
                        <img src="../../../public/assets/img/router-sucursal.png" alt="Router sucursal norte" class="img-fluid h-100 object-fit-cover">
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Enrutador de sucursal para la red local y VPN de acceso remoto.
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="text-danger small fw-semibold"><i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i>Desconectado</span>
                        <div>
                            <a href="formActualizarDispositivos.php" class="btn btn-sm btn-outline-secondary me-1" title="Editar">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Eliminar">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 5: Switch datos -->
            <div class="col-12 col-md-6 col-lg-4 device-card" data-id="5">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-network-wired"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0 device-name">Switch datos</h2>
                            <small class="text-muted d-block">192.168.1.18</small>
                            <small class="text-primary fw-medium"><i class="fa-solid fa-location-dot me-1"></i>Sala de Servidores</small>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center" style="height: 140px;">
                        <img src="../../../public/assets/img/switch-datos.png" alt="Switch datos" class="img-fluid h-100 object-fit-cover">
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Conmutador de agregación para servidores, almacenamiento y equipos de respaldo.
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="text-success small fw-semibold"><i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i>Conectado</span>
                        <div>
                            <a href="formActualizarDispositivos.php" class="btn btn-sm btn-outline-secondary me-1" title="Editar">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Eliminar">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 6: PC administración -->
            <div class="col-12 col-md-6 col-lg-4 device-card" data-id="6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-desktop"></i>
                        </div>
                        <div>
                            <h2 class="h6 fw-bold mb-0 device-name">PC administración</h2>
                            <small class="text-muted d-block">192.168.1.50</small>
                            <small class="text-primary fw-medium"><i class="fa-solid fa-location-dot me-1"></i>Oficina Administración</small>
                        </div>
                    </div>
                    <div class="bg-light rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center" style="height: 140px;">
                        <img src="../../../public/assets/img/pc-admin.png" alt="PC administración" class="img-fluid h-100 object-fit-cover">
                    </div>
                    <p class="text-muted small flex-grow-1 mb-3">
                        Equipo de escritorio para tareas administrativas, monitoreo y gestión de usuarios.
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="text-danger small fw-semibold"><i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i>Desconectado</span>
                        <div>
                            <a href="formActualizarDispositivos.php" class="btn btn-sm btn-outline-secondary me-1" title="Editar">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Eliminar">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
<script src="<?= $assetRoot ?>/js/dispositivos.js"></script>
</div>
</main>
</div>
</div>
</body>
</html>