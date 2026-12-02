<?php
$tituloPagina = $titulo ?? 'Actualizar incidencia - Sistema de Gestión de Redes';
$paginaActual = 'incidencias';
include __DIR__ . '/../layouts/sidebar.php';

$urlApiIncidencias = htmlspecialchars($basePath . '/api/incidencias', ENT_QUOTES, 'UTF-8');
$urlApiDispositivos = htmlspecialchars($basePath . '/api/dispositivos', ENT_QUOTES, 'UTF-8');

$idSolicitado = trim((string)($incidenciaId ?? ($_GET['id'] ?? '')));
$incidenciaActual = $incidencia ?? null;
$dispositivosLista = $dispositivos ?? null;
$mensajeErrorCarga = $errorCarga ?? '';

if (($incidenciaActual === null && $idSolicitado !== '' && $mensajeErrorCarga === '') || $dispositivosLista === null) {
    $autoload = __DIR__ . '/../../../vendor/autoload.php';
    if (!class_exists(\App\Repositories\IncidenciaRepository::class) && file_exists($autoload)) {
        require_once $autoload;
    }

    if ($incidenciaActual === null && $idSolicitado !== '' && class_exists(\App\Repositories\IncidenciaRepository::class)) {
        try {
            $incidenciaActual = (new \App\Repositories\IncidenciaRepository())->findById($idSolicitado);
            if ($incidenciaActual === null) {
                $mensajeErrorCarga = "La incidencia con ID {$idSolicitado} no fue encontrada.";
            }
        } catch (\Throwable) {
            $incidenciaActual = null;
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

$normalizarCategoria = static function (?string $codigo): string {
    $clave = strtoupper(trim((string)$codigo));
    return match ($clave) {
        '01', 'CO', 'CN' => 'CN',
        '02', 'RD', 'RE' => 'RD',
        '03', 'HW' => 'HW',
        '04', 'CF' => 'CF',
        '05', 'SG', 'SE' => 'SG',
        '06', 'OT' => 'OT',
        default => $clave,
    };
};

$normalizarPrioridad = static function (?string $codigo): string {
    $clave = strtoupper(trim((string)$codigo));
    return match ($clave) {
        'BJ', 'BA', 'BAJA' => 'BJ',
        'MD', 'ME', 'MEDIA' => 'MD',
        'AL', 'ALTA' => 'AL',
        'CR', 'CRITICA', 'CRÍTICA' => 'CR',
        default => $clave !== '' ? $clave : 'MD',
    };
};

$normalizarEstado = static function (?string $codigo): string {
    $clave = strtoupper(trim((string)$codigo));
    return match ($clave) {
        '1', 'P' => '1',
        '2' => '2',
        '3', 'T', 'S', 'R' => '3',
        '0', 'C' => '0',
        default => $clave !== '' ? $clave : '1',
    };
};

$infoBadgeEstado = static function (string $codigo): array {
    return match ($codigo) {
        '1' => ['Pendiente', 'text-bg-warning'],
        '2' => ['En atención', 'text-bg-primary'],
        '3' => ['Solucionada', 'text-bg-success'],
        default => ['Sin estado', 'text-bg-secondary'],
    };
};

$valorId = (string)($incidenciaActual['incid_id'] ?? $idSolicitado);
$valorDisId = (string)($incidenciaActual['dis_id'] ?? '');
$valorFeing = (string)($incidenciaActual['incid_feing'] ?? '');
$valorFecha = $valorFeing !== '' ? substr($valorFeing, 0, 10) : '';
$valorTitulo = (string)($incidenciaActual['incid_titulo'] ?? '');
$valorDesc = (string)($incidenciaActual['incid_desc'] ?? '');
$valorTipo = $normalizarCategoria($incidenciaActual['incid_tipo'] ?? '');
$valorPrioridad = $normalizarPrioridad($incidenciaActual['incid_prioridad'] ?? 'MD');
$valorEstado = $normalizarEstado($incidenciaActual['incid_stat'] ?? '1');
$valorOrigen = (string)($incidenciaActual['incid_origen'] ?? 'M');
[$textoBadge, $claseBadge] = $infoBadgeEstado($valorEstado);
?>

<div class="flex-grow-1 d-flex flex-column">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container-fluid p-4 flex-grow-1">
        <div class="mb-4">
            <a href="<?= $urlIncidencias ?>" class="link-secondary text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Volver a incidencias
            </a>
            <h1 class="h4 fw-bold mt-3 mb-1">Actualizar incidencia</h1>
            <p class="text-secondary small mb-0">Revisa y modifica los datos o cambia el estado de la incidencia.</p>
        </div>

        <section class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Información de la incidencia</h2>
                        <p class="text-secondary small mb-0">Los campos marcados con * son obligatorios.</p>
                    </div>
                    <span id="badgeEstadoIncidencia" class="badge <?= $claseBadge ?>"><?= htmlspecialchars($textoBadge, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>

            <div class="card-body p-4">
                <div id="alertaActualizarIncidencia"
                     class="alert <?= $mensajeErrorCarga !== '' ? 'alert-danger' : 'd-none' ?>"
                     role="alert"
                     aria-live="polite"><?= htmlspecialchars($mensajeErrorCarga, ENT_QUOTES, 'UTF-8') ?></div>

                <form id="formActualizarIncidencia"
                      method="post"
                      novalidate
                      data-incidencia-id="<?= htmlspecialchars($valorId, ENT_QUOTES, 'UTF-8') ?>"
                      data-api-url="<?= $urlApiIncidencias ?>"
                      data-api-dispositivos-url="<?= $urlApiDispositivos ?>"
                      data-list-url="<?= $urlIncidencias ?>"
                      data-asset-root="<?= $assetRoot ?>"
                      data-feing-original="<?= htmlspecialchars($valorFeing, ENT_QUOTES, 'UTF-8') ?>"
                      data-origen="<?= htmlspecialchars($valorOrigen, ENT_QUOTES, 'UTF-8') ?>">
                    <div class="row g-3">
                        <div class="col-12 col-md-3">
                            <label for="incid_id" class="form-label fw-semibold">ID de incidencia</label>
                            <input id="incid_id"
                                   name="incid_id"
                                   type="text"
                                   class="form-control bg-light"
                                   maxlength="10"
                                   value="<?= htmlspecialchars($valorId, ENT_QUOTES, 'UTF-8') ?>"
                                   readonly
                                   aria-readonly="true">
                            <div class="form-text">El ID no se puede modificar.</div>
                        </div>

                        <div class="col-12 col-md-5">
                            <label for="dis_id" class="form-label fw-semibold">Dispositivo afectado *</label>
                            <select id="dis_id" name="dis_id" class="form-select" required aria-describedby="dis_idError">
                                <option value="" <?= $valorDisId === '' ? 'selected' : '' ?> disabled>Selecciona un dispositivo</option>
                                <?php foreach ($dispositivosLista as $disp): ?>
                                    <?php
                                    $dispIdRaw = (string)($disp['dis_id'] ?? '');
                                    $dispId = htmlspecialchars($dispIdRaw, ENT_QUOTES, 'UTF-8');
                                    $dispNombre = htmlspecialchars((string)($disp['dis_nombre'] ?? 'Sin nombre'), ENT_QUOTES, 'UTF-8');
                                    $dispIp = htmlspecialchars((string)($disp['dis_ip'] ?? ''), ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <option value="<?= $dispId ?>" <?= $dispIdRaw === $valorDisId ? 'selected' : '' ?>>
                                        <?= $dispNombre ?><?= $dispIp !== '' ? " — {$dispIp}" : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback" id="dis_idError">Selecciona el dispositivo afectado.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="fecha" class="form-label fw-semibold">Fecha de la incidencia *</label>
                            <input id="fecha"
                                   name="fecha"
                                   type="date"
                                   class="form-control"
                                   value="<?= htmlspecialchars($valorFecha, ENT_QUOTES, 'UTF-8') ?>"
                                   required
                                   aria-describedby="fechaError">
                            <div class="invalid-feedback" id="fechaError">Selecciona la fecha de la incidencia.</div>
                        </div>

                        <div class="col-12">
                            <label for="incid_titulo" class="form-label fw-semibold">Título de la falla *</label>
                            <input id="incid_titulo"
                                   name="incid_titulo"
                                   type="text"
                                   class="form-control"
                                   value="<?= htmlspecialchars($valorTitulo, ENT_QUOTES, 'UTF-8') ?>"
                                   maxlength="150"
                                   required
                                   aria-describedby="incid_tituloError">
                            <div class="invalid-feedback" id="incid_tituloError">Ingresa el título de la falla.</div>
                        </div>

                        <div class="col-12">
                            <label for="incid_desc" class="form-label fw-semibold">Descripción de la falla *</label>
                            <textarea id="incid_desc"
                                      name="incid_desc"
                                      class="form-control"
                                      rows="4"
                                      maxlength="250"
                                      required
                                      aria-describedby="incid_descError"><?= htmlspecialchars($valorDesc, ENT_QUOTES, 'UTF-8') ?></textarea>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <div class="form-text m-0">Describe el problema con el mayor detalle posible (máximo 250 caracteres).</div>
                                <small class="text-secondary"><span id="contadorDescIncidencia">0</span> / 250</small>
                            </div>
                            <div class="invalid-feedback" id="incid_descError">Ingresa la descripción de la falla.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="incid_tipo" class="form-label fw-semibold">Tipo o categoría *</label>
                            <select id="incid_tipo" name="incid_tipo" class="form-select" required aria-describedby="incid_tipoError">
                                <option value="" <?= $valorTipo === '' ? 'selected' : '' ?> disabled>Selecciona una categoría</option>
                                <option value="CN" <?= $valorTipo === 'CN' ? 'selected' : '' ?>>Conectividad</option>
                                <option value="HW" <?= $valorTipo === 'HW' ? 'selected' : '' ?>>Hardware</option>
                                <option value="RD" <?= $valorTipo === 'RD' ? 'selected' : '' ?>>Rendimiento</option>
                                <option value="CF" <?= $valorTipo === 'CF' ? 'selected' : '' ?>>Configuración</option>
                                <option value="SG" <?= $valorTipo === 'SG' ? 'selected' : '' ?>>Seguridad</option>
                                <option value="OT" <?= $valorTipo === 'OT' ? 'selected' : '' ?>>Otro</option>
                            </select>
                            <div class="invalid-feedback" id="incid_tipoError">Selecciona un tipo o categoría.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="incid_prioridad" class="form-label fw-semibold">Prioridad</label>
                            <select id="incid_prioridad" name="incid_prioridad" class="form-select">
                                <option value="MD" <?= $valorPrioridad === 'MD' ? 'selected' : '' ?>>Media</option>
                                <option value="BJ" <?= $valorPrioridad === 'BJ' ? 'selected' : '' ?>>Baja</option>
                                <option value="AL" <?= $valorPrioridad === 'AL' ? 'selected' : '' ?>>Alta</option>
                                <option value="CR" <?= $valorPrioridad === 'CR' ? 'selected' : '' ?>>Crítica</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="incid_stat" class="form-label fw-semibold">Estado *</label>
                            <select id="incid_stat" name="incid_stat" class="form-select" required aria-describedby="incid_statError">
                                <option value="" <?= $valorEstado === '' ? 'selected' : '' ?> disabled>Selecciona un estado</option>
                                <option value="1" <?= $valorEstado === '1' ? 'selected' : '' ?>>Pendiente</option>
                                <option value="2" <?= $valorEstado === '2' ? 'selected' : '' ?>>En atención</option>
                                <option value="3" <?= $valorEstado === '3' ? 'selected' : '' ?>>Solucionada</option>
                            </select>
                            <div class="invalid-feedback" id="incid_statError">Selecciona el estado de la incidencia.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 border-top mt-4 pt-4">
                        <span class="small text-secondary">Revisa la información antes de guardar los cambios.</span>
                        <div class="d-flex gap-2">
                            <a href="<?= $urlIncidencias ?>" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" id="btnGuardarIncidencia" class="btn btn-primary" <?= $mensajeErrorCarga !== '' ? 'disabled' : '' ?>>
                                <i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Guardar cambios
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</div>

<div class="modal fade" id="modalResultadoActualizacionIncidencia" tabindex="-1" aria-labelledby="tituloResultadoActualizacionIncidencia" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="tituloResultadoActualizacionIncidencia">
                    <i class="fa-solid fa-circle-check text-primary me-2" aria-hidden="true"></i>Incidencia actualizada
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="mensajeResultadoActualizacionIncidencia" role="status" aria-live="polite">
                Los cambios de la incidencia se guardaron correctamente.
            </div>
            <div class="modal-footer">
                <a href="<?= $urlIncidencias ?>" class="btn btn-primary">Aceptar</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $assetRoot ?>/js/main.js"></script>
<script src="<?= $assetRoot ?>/js/form_actualizar_incidencia.js"></script>
</body>
</html>
