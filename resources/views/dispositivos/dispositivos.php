<?php
$tituloPagina = $titulo ?? 'Dispositivos - Sistema de Gestión de Redes';
$paginaActual = 'dispositivos';
$sidebarFile = __DIR__ . '/../layouts/sidebar.php';
$headerFile = __DIR__ . '/../layouts/header.php';
$tieneLayout = file_exists($sidebarFile) && file_exists($headerFile);

if ($tieneLayout) {
    include $sidebarFile;
} else {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    $basePath = $basePath === '.' ? '' : $basePath;
    $assetRoot = htmlspecialchars($basePath . '/assets', ENT_QUOTES, 'UTF-8');
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tituloPagina ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-light">
    <div class="d-flex min-vh-100">
    <?php
}
?>

<!-- ÁREA PRINCIPAL DERECHA -->
<div class="flex-grow-1 d-flex flex-column">

    <?php if ($tieneLayout): ?>
        <?php include $headerFile; ?>
    <?php endif; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container-fluid p-4">

        <!-- BARRA DE HERRAMIENTAS: BUSCADOR + BOTÓN NUEVO -->
        <div class="d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" class="form-control border-start-0 search-input" placeholder="Buscar dispositivo">
            </div>

            <a href="<?= $urlNuevoDispositivo ?>" class="btn btn-primary fw-semibold">
                <i class="fa-solid fa-circle-plus me-1"></i> Nuevo
            </a>
        </div>

        <!-- CUADRÍCULA DE TARJETAS (CARGADAS DESDE GET /api/dispositivos) -->
        <div class="row g-4" id="listaDispositivos" data-asset-root="<?= $assetRoot ?>">
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    Cargando dispositivos...
                </div>
            </div>
        </div>
    </main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetRoot ?>/js/main.js"></script>
<?php if (file_exists(__DIR__ . '/../../../public/assets/js/animacion.js')): ?>
<script src="<?= $assetRoot ?>/js/animacion.js"></script>
<?php endif; ?>
<script src="<?= $assetRoot ?>/js/dispositivos.js"></script>
</body>
</html>
