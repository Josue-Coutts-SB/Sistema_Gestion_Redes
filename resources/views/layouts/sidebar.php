<?php
if (defined('APP_BASE_PATH')) {
    $basePath = APP_BASE_PATH;
} else {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $viewPathMarker = '/resources/views/';
    $viewPathPosition = strpos($scriptName, $viewPathMarker);

    if ($viewPathPosition !== false) {
        $basePath = substr($scriptName, 0, $viewPathPosition) . '/public';
    } else {
        $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        $basePath = $basePath === '.' ? '' : $basePath;
    }
}

$urlInicio = htmlspecialchars(($basePath !== '' ? $basePath : '') . '/', ENT_QUOTES, 'UTF-8');
$urlDispositivos = htmlspecialchars($basePath . '/dispositivos', ENT_QUOTES, 'UTF-8');
$urlMonitoreo = htmlspecialchars($basePath . '/monitoreo', ENT_QUOTES, 'UTF-8');
$urlIncidencias = htmlspecialchars($basePath . '/incidencias', ENT_QUOTES, 'UTF-8');
$assetRoot = htmlspecialchars($basePath . '/assets', ENT_QUOTES, 'UTF-8');
?>
<!-- BARRA LATERAL IZQUIERDA (SIDEBAR) -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?? 'Sistema de Gestión de Redes' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Tu único CSS personalizado para el sidebar y topbar -->
    <link rel="stylesheet" href="<?= $assetRoot ?>/css/layout.css">
    <?php if (!empty($hojaEstilo)): ?>
        <link rel="stylesheet" href="<?= $assetRoot ?>/css/<?= htmlspecialchars($hojaEstilo, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <script>window.APP_BASE_PATH = <?= json_encode($basePath, JSON_UNESCAPED_SLASHES) ?>;</script>
</head>

<body class="bg-light">
    <div class="d-flex min-vh-100">

        <aside class="sidebar">
            <div class="sidebar-top">
                <a href="<?= $urlInicio ?>" class="sidebar-brand" title="Sistema de Gestión de Redes">
                    <i class="fa-solid fa-globe"></i>
                </a>
            </div>

            <nav class="sidebar-nav">
                <ul>
                    <li class="nav-item <?= ($paginaActual ?? '') === 'dashboard' ? 'active' : '' ?>">
                        <a href="<?= $urlInicio ?>" class="nav-link" title="dashboard">
                            <i class="fa-solid fa-house"></i>
                            <span class="nav-text">Inicio</span>
                        </a>
                    </li>
                    <li class="nav-item <?= ($paginaActual ?? '') === 'dispositivos' ? 'active' : '' ?>">
                        <a href="<?= $urlDispositivos ?>" class="nav-link" title="Dispositivos">
                            <i class="fa-solid fa-layer-group"></i>
                            <span class="nav-text">Dispositivos</span>
                        </a>
                    </li>
                    <li class="nav-item <?= ($paginaActual ?? '') === 'monitoreo' ? 'active' : '' ?>">
                        <a href="<?= $urlMonitoreo ?>" class="nav-link" title="Monitoreo">
                            <i class="fa-solid fa-map-pin"></i>
                            <span class="nav-text">Monitoreo</span>
                        </a>
                    </li>
                    <li class="nav-item <?= ($paginaActual ?? '') === 'incidencias' ? 'active' : '' ?>">
                        <a href="<?= $urlIncidencias ?>" class="nav-link" title="Incidencias">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span class="nav-text">Incidencias</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-bottom">
                <button type="button" class="btn-toggle-sidebar" title="Menú">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </aside>
