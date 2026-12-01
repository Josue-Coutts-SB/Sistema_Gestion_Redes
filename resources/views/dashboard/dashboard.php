<?php
$tituloPagina = $titulo ?? 'Panel principal - Sistema de Gestión de Redes';
$paginaActual = 'inicio';
$hojaEstilo = 'dashboard.css';
include __DIR__ . '/../layouts/sidebar.php';

$urlDispositivos = htmlspecialchars($basePath . '/dispositivos', ENT_QUOTES, 'UTF-8');
$urlIncidencias = htmlspecialchars($basePath . '/incidencias', ENT_QUOTES, 'UTF-8');
?>

<div class="dashboard-shell flex-grow-1 d-flex flex-column">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="dashboard-page container-fluid flex-grow-1">
        <div class="dashboard-toolbar">
            <label class="dashboard-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <span class="visually-hidden">Buscar dispositivo</span>
                <input type="search" placeholder="Buscar dispositivo">
            </label>
            <a href="../monitoreo/monitoreo.php" class="btn btn-primary dashboard-monitoring-btn">
                <i class="fa-solid fa-arrow-trend-up me-1" aria-hidden="true"></i>
                Monitoreo
            </a>
        </div>

        <section class="row g-3 dashboard-metrics" aria-label="Resumen de dispositivos">
            <div class="col-6 col-xl-3">
                <article class="dashboard-card metric-card">
                    <span class="metric-label">Equipos registrados</span>
                    <strong class="metric-value">6</strong>
                    <span class="metric-caption">Inventario actual del sistema</span>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="dashboard-card metric-card">
                    <span class="metric-label">Conectados</span>
                    <strong class="metric-value text-success">3</strong>
                    <span class="metric-caption">Dispositivos en estado conectado</span>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="dashboard-card metric-card">
                    <span class="metric-label">Desconectados</span>
                    <strong class="metric-value text-danger">1</strong>
                    <span class="metric-caption">Requiere nueva revisión</span>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="dashboard-card metric-card">
                    <span class="metric-label">Sin comprobar</span>
                    <strong class="metric-value text-warning-emphasis">2</strong>
                    <span class="metric-caption">Pendientes de validación</span>
                </article>
            </div>
        </section>

        <div class="row g-3 dashboard-content">
            <div class="col-12 col-lg-8">
                <section class="dashboard-section" aria-labelledby="devices-heading">
                    <div class="section-heading">
                        <h1 id="devices-heading">Dispositivos</h1>
                        <a href="<?= $urlDispositivos ?>">6 equipos registrados</a>
                    </div>

                    <div class="dashboard-card device-list">
                        <a class="device-row" href="<?= $urlDispositivos ?>">
                            <span class="device-icon device-icon-blue"><i class="fa-solid fa-wifi" aria-hidden="true"></i></span>
                            <span class="device-info">
                                <strong>Router principal</strong>
                                <small>192.168.1.1</small>
                            </span>
                            <span class="device-status status-connected"><i></i>Conectado</span>
                        </a>
                        <a class="device-row" href="<?= $urlDispositivos ?>">
                            <span class="device-icon device-icon-purple"><i class="fa-solid fa-network-wired" aria-hidden="true"></i></span>
                            <span class="device-info">
                                <strong>Switch planta baja</strong>
                                <small>192.168.1.12</small>
                            </span>
                            <span class="device-status status-pending"><i></i>Sin comprobar</span>
                        </a>
                        <a class="device-row" href="<?= $urlDispositivos ?>">
                            <span class="device-icon device-icon-green"><i class="fa-solid fa-tower-broadcast" aria-hidden="true"></i></span>
                            <span class="device-info">
                                <strong>AP recepción</strong>
                                <small>192.168.1.25</small>
                            </span>
                            <span class="device-status status-connected"><i></i>Conectado</span>
                        </a>
                        <a class="device-row" href="<?= $urlDispositivos ?>">
                            <span class="device-icon device-icon-blue"><i class="fa-solid fa-wifi" aria-hidden="true"></i></span>
                            <span class="device-info">
                                <strong>Router sucursal norte</strong>
                                <small>10.1.2.1</small>
                            </span>
                            <span class="device-status status-disconnected"><i></i>Desconectado</span>
                        </a>
                    </div>
                </section>

                <section class="dashboard-section status-section" aria-labelledby="status-heading">
                    <div class="section-heading">
                        <h2 id="status-heading">Estados registrados</h2>
                        <span>Resumen del inventario</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <article class="dashboard-card status-device-card">
                                <span class="device-icon device-icon-blue"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
                                <div class="device-info">
                                    <strong>Router principal</strong>
                                    <small>192.168.1.1</small>
                                    <span class="device-status status-connected"><i></i>Conectado</span>
                                </div>
                            </article>
                        </div>
                        <div class="col-12 col-md-6">
                            <article class="dashboard-card status-device-card">
                                <span class="device-icon device-icon-purple"><i class="fa-solid fa-network-wired" aria-hidden="true"></i></span>
                                <div class="device-info">
                                    <strong>Switch planta baja</strong>
                                    <small>192.168.1.12</small>
                                    <span class="device-status status-pending"><i></i>Sin comprobar</span>
                                </div>
                            </article>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="col-12 col-lg-4 dashboard-aside">
                <section class="dashboard-card quick-access" aria-labelledby="quick-access-heading">
                    <h2 id="quick-access-heading">Acceso rápido</h2>
                    <a class="quick-link" href="<?= $urlDispositivos ?>">
                        <span class="device-icon device-icon-blue"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
                        <span><strong>Dispositivos</strong><small>Gestión del inventario</small></span>
                        <i class="fa-solid fa-chevron-right quick-chevron" aria-hidden="true"></i>
                    </a>
                    <a class="quick-link" href="<?= $urlMonitoreo ?>">
                        <span class="device-icon device-icon-purple"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
                        <span><strong>Monitoreo</strong><small>Estado de la red</small></span>
                        <i class="fa-solid fa-chevron-right quick-chevron" aria-hidden="true"></i>
                    </a>
                    <a class="quick-link" href="<?= $urlIncidencias ?>">
                        <span class="device-icon device-icon-green"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
                        <span><strong>Incidencias</strong><small>Reportes y seguimiento</small></span>
                        <i class="fa-solid fa-chevron-right quick-chevron" aria-hidden="true"></i>
                    </a>
                </section>

                <section class="dashboard-card notification-card" aria-labelledby="notification-heading">
                    <h2 id="notification-heading">Notificación</h2>
                    <p>El registro del Router sucursal norte indica el estado Desconectado. Revisa su conexión.</p>
                    <a class="device-status status-disconnected" href="<?= $urlIncidencias ?>"><i></i>Desconectado</a>
                </section>
            </aside>
        </div>
    </main>
</div>
</div>
</body>
</html>