<?php
$tituloPagina = $titulo ?? 'Registrar incidencia - Sistema de Gestión de Redes';
$paginaActual = 'incidencias';
include __DIR__ . '/../layouts/sidebar.php';

$urlApiIncidencias = htmlspecialchars($basePath . '/api/incidencias', ENT_QUOTES, 'UTF-8');
$urlApiDispositivos = htmlspecialchars($basePath . '/api/dispositivos', ENT_QUOTES, 'UTF-8');

$incidIdValor = $incidId ?? null;
$dispositivosLista = $dispositivos ?? null;

if ($incidIdValor === null || $dispositivosLista === null) {
    $autoload = __DIR__ . '/../../../vendor/autoload.php';
    if (!class_exists(\App\Repositories\IncidenciaRepository::class) && file_exists($autoload)) {
        require_once $autoload;
    }

    if ($incidIdValor === null) {
        $incidIdValor = '';
        if (class_exists(\App\Repositories\IncidenciaRepository::class)) {
            try {
                $incidIdValor = (new \App\Repositories\IncidenciaRepository())->generateNextId();
            } catch (\Throwable) {
                $incidIdValor = '';
            }
        }
    }

    if ($dispositivosLista === null) {
        $dispositivosLista = [];
        if (class_exists(\App\Repositories\DispositivoRepository::class)) {
            try {
                $dispositivosLista = (new \App\Repositories\DispositivoRepository())->findAll();
            } catch (\Throwable) {
                $dispositivosLista = [];
            }
        }
    }
}
?>

<div class="flex-grow-1 d-flex flex-column">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container-fluid p-4 flex-grow-1">
        <div class="mb-4">
            <a href="<?= $urlIncidencias ?>" class="link-secondary text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Volver a incidencias
            </a>
            <h1 class="h4 fw-bold mt-3 mb-1">Registrar incidencia</h1>
            <p class="text-secondary small mb-0">Completa la información de la falla y el dispositivo afectado.</p>
        </div>

        <section class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <h2 class="h6 fw-bold mb-1">Información de la incidencia</h2>
                <p class="text-secondary small mb-0">Los campos marcados con * son obligatorios.</p>
            </div>

            <div class="card-body p-4">
                <div id="alertaFormularioIncidencia" class="alert d-none" role="alert" aria-live="polite"></div>

                <form id="formAgregarIncidencia"
                      method="post"
                      novalidate
                      data-api-url="<?= $urlApiIncidencias ?>"
                      data-api-dispositivos-url="<?= $urlApiDispositivos ?>"
                      data-list-url="<?= $urlIncidencias ?>"
                      data-asset-root="<?= $assetRoot ?>">
                    <div class="row g-3">
                        <div class="col-12 col-md-3">
                            <label for="incid_id" class="form-label fw-semibold">ID de incidencia</label>
                            <input id="incid_id" name="incid_id" type="text" class="form-control bg-light" maxlength="10" value="<?= htmlspecialchars((string)$incidIdValor, ENT_QUOTES, 'UTF-8') ?>" readonly aria-readonly="true">
                            <div class="form-text">Generado automáticamente.</div>
                        </div>

                        <div class="col-12 col-md-5">
                            <label for="dis_id" class="form-label fw-semibold">Dispositivo afectado *</label>
                            <select id="dis_id" name="dis_id" class="form-select" required aria-describedby="dis_idError">
                                <option value="" selected disabled>Selecciona un dispositivo</option>
                                <?php foreach ($dispositivosLista as $disp): ?>
                                    <?php
                                    $dispId = htmlspecialchars((string)($disp['dis_id'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $dispNombre = htmlspecialchars((string)($disp['dis_nombre'] ?? 'Sin nombre'), ENT_QUOTES, 'UTF-8');
                                    $dispIp = htmlspecialchars((string)($disp['dis_ip'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <option value="<?= $dispId ?>"><?= $dispNombre ?><?= $dispIp !== '' ? " — {$dispIp}" : '' ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback" id="dis_idError">Selecciona el dispositivo afectado.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="fecha" class="form-label fw-semibold">Fecha de la incidencia *</label>
                            <input id="fecha" name="fecha" type="date" class="form-control" value="<?= date('Y-m-d') ?>" required aria-describedby="fechaError">
                            <div class="invalid-feedback" id="fechaError">Selecciona la fecha de la incidencia.</div>
                        </div>

                        <div class="col-12">
                            <label for="incid_titulo" class="form-label fw-semibold">Título de la falla *</label>
                            <input id="incid_titulo" name="incid_titulo" type="text" class="form-control" maxlength="150" placeholder="Ej. Intermitencia en la conexión" required aria-describedby="incid_tituloError">
                            <div class="invalid-feedback" id="incid_tituloError">Ingresa el título de la falla.</div>
                        </div>

                        <div class="col-12">
                            <label for="incid_desc" class="form-label fw-semibold">Descripción de la falla *</label>
                            <textarea id="incid_desc" name="incid_desc" class="form-control" rows="4" maxlength="250" placeholder="Describe qué ocurre y cuándo se presenta." required aria-describedby="incid_descError"></textarea>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <div class="form-text m-0">Describe el problema con el mayor detalle posible (máximo 250 caracteres).</div>
                                <small class="text-secondary"><span id="contadorDescIncidencia">0</span> / 250</small>
                            </div>
                            <div class="invalid-feedback" id="incid_descError">Ingresa la descripción de la falla.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="incid_tipo" class="form-label fw-semibold">Tipo o categoría *</label>
                            <select id="incid_tipo" name="incid_tipo" class="form-select" required aria-describedby="incid_tipoError">
                                <option value="" selected disabled>Selecciona una categoría</option>
                                <option value="CN">Conectividad</option>
                                <option value="HW">Hardware</option>
                                <option value="RD">Rendimiento</option>
                                <option value="CF">Configuración</option>
                                <option value="SG">Seguridad</option>
                                <option value="OT">Otro</option>
                            </select>
                            <div class="invalid-feedback" id="incid_tipoError">Selecciona un tipo o categoría.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="incid_prioridad" class="form-label fw-semibold">Prioridad</label>
                            <select id="incid_prioridad" name="incid_prioridad" class="form-select">
                                <option value="MD" selected>Media</option>
                                <option value="BJ">Baja</option>
                                <option value="AL">Alta</option>
                                <option value="CR">Crítica</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="incid_stat" class="form-label fw-semibold">Estado *</label>
                            <select id="incid_stat" name="incid_stat" class="form-select" required aria-describedby="incid_statError">
                                <option value="" selected disabled>Selecciona un estado</option>
                                <option value="1">Pendiente</option>
                                <option value="2">En atención</option>
                                <option value="3">Solucionada</option>
                            </select>
                            <div class="invalid-feedback" id="incid_statError">Selecciona el estado inicial.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 border-top mt-4 pt-4">
                        <span class="small text-secondary">Revisa los datos antes de registrar la incidencia.</span>
                        <div class="d-flex gap-2">
                            <a href="<?= $urlIncidencias ?>" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" id="btnRegistrarIncidencia" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Registrar incidencia
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</div>

<div class="modal fade" id="resultadoRegistroIncidencia" tabindex="-1" aria-labelledby="resultadoRegistroIncidenciaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="resultadoRegistroIncidenciaTitulo">
                    <i class="fa-solid fa-circle-check text-primary me-2" aria-hidden="true"></i>Incidencia registrada
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="resultadoRegistroIncidenciaMensaje" role="status" aria-live="polite">
                La incidencia se registró correctamente en la base de datos.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" id="btnRegistrarOtraIncidencia" data-bs-dismiss="modal">Registrar otra</button>
                <a href="<?= $urlIncidencias ?>" class="btn btn-primary" id="btnIrIncidencias">Aceptar</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetRoot ?>/js/main.js"></script>
<script src="<?= $assetRoot ?>/js/form_agregar_incidencia.js"></script>
</body>
</html>
