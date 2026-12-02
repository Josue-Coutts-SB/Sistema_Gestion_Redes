<?php
$tituloPagina = $titulo ?? 'Incidencias - Sistema de Gestión de Redes';
$paginaActual = 'incidencias';
include __DIR__ . '/../layouts/sidebar.php';
$urlNuevaIncidencia = htmlspecialchars($basePath . '/incidencias/nueva', ENT_QUOTES, 'UTF-8');
$urlEditarIncidencia = htmlspecialchars($basePath . '/incidencias/editar', ENT_QUOTES, 'UTF-8');
?>

<div class="flex-grow-1 d-flex flex-column">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container-fluid p-4 flex-grow-1">
        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
            <div>
                <h1 class="h5 fw-bold mb-1">Incidencias</h1>
                <p class="text-secondary small mb-0">Consulta y organiza los reportes de fallas de tus dispositivos.</p>
            </div>
            <a href="<?= $urlNuevaIncidencia ?>" class="btn btn-primary fw-semibold">
                <i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Registrar incidencia
            </a>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-12 col-md-6 col-lg-5">
                <label class="visually-hidden" for="buscar-incidencia">Buscar incidencia</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-secondary">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </span>
                    <input id="buscar-incidencia" type="search" class="form-control" placeholder="Buscar por equipo o falla">
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label class="visually-hidden" for="filtro-estado">Filtrar por estado</label>
                <select id="filtro-estado" class="form-select">
                    <option selected>Todos los estados</option>
                    <option>En proceso</option>
                    <option>Terminada</option>
                    <option>Cerrada</option>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-4">
                <label class="visually-hidden" for="filtro-categoria">Filtrar por categoría</label>
                <select id="filtro-categoria" class="form-select">
                    <option selected>Todas las categorías</option>
                    <option>Conectividad</option>
                    <option>Rendimiento</option>
                    <option>Hardware</option>
                    <option>Configuración</option>
                    <option>Seguridad</option>
                    <option>Otro</option>
                </select>
            </div>
        </div>

        <div class="table-responsive rounded-4 shadow-sm">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th scope="col" class="py-3">Dispositivo</th>
                        <th scope="col" class="py-3">Fecha</th>
                        <th scope="col" class="py-3">Descripción de la falla</th>
                        <th scope="col" class="py-3">Categoría</th>
                        <th scope="col" class="py-3">Estado</th>
                        <th scope="col" class="py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaIncidencias" data-asset-root="<?= $assetRoot ?>" data-edit-url="<?= $urlEditarIncidencia ?>">
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Cargando incidencias...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetRoot ?>/js/main.js"></script>
<script src="<?= $assetRoot ?>/js/animacion.js"></script>
<script src="<?= $assetRoot ?>/js/incidencias.js"></script>
</body>
</html>
