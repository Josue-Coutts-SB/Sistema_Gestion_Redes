<?php
$paginaActual = $paginaActual ?? 'dispositivos';
$basePath = $basePath ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10192b">
    <title><?= htmlspecialchars($titulo ?? 'Gestión de Red', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="app-sidebar" aria-label="Navegación principal">
        <a class="app-sidebar__brand" href="/dispositivos" aria-label="Gestión de red" title="Gestión de red">
            <i class="bi bi-globe2" aria-hidden="true"></i>
        </a>
        <a class="app-sidebar__link <?= $paginaActual === 'dashboard' ? 'is-active' : '' ?>" href="/dispositivos" aria-label="Inicio" title="Inicio">
            <i class="bi bi-house-door" aria-hidden="true"></i>
        </a>
        <a class="app-sidebar__link <?= $paginaActual === 'dispositivos' ? 'is-active' : '' ?>" href="/dispositivos" aria-label="Dispositivos" title="Dispositivos">
            <i class="bi bi-hdd-network" aria-hidden="true"></i>
        </a>
        <a class="app-sidebar__link" href="/incidencias" aria-label="Incidencias" title="Incidencias">
            <i class="bi bi-people" aria-hidden="true"></i>
        </a>
        <a class="app-sidebar__link" href="/monitoreo" aria-label="Monitoreo" title="Monitoreo">
            <i class="bi bi-geo-alt" aria-hidden="true"></i>
        </a>
        <a class="app-sidebar__link app-sidebar__link--bottom" href="/dispositivos" aria-label="Volver a dispositivos" title="Dispositivos">
            <i class="bi bi-list" aria-hidden="true"></i>
        </a>
    </aside>
    <div class="app-main">
