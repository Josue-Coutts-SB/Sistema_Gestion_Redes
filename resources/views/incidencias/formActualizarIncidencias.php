<?php
$tituloPagina = $titulo ?? 'Actualizar incidencia - Sistema de Gestión de Redes';
$paginaActual = 'incidencias';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="flex-grow-1 d-flex flex-column">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container-fluid p-4 flex-grow-1">
        <div class="mb-4">
            <a href="<?= $urlIncidencias ?>" class="link-secondary text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Volver a incidencias
            </a>
            <h1 class="h4 fw-bold mt-3 mb-1">Actualizar incidencia</h1>
            <p class="text-secondary small mb-0">Revisa la información y cambia el estado de la incidencia.</p>
        </div>

        <section class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <h2 class="h6 fw-bold mb-1">Información de la incidencia</h2>
                        <p class="text-secondary small mb-0">Valores de ejemplo para mostrar el formulario de actualización.</p>
                    </div>
                    <span class="badge text-bg-warning">Pendiente</span>
                </div>
            </div>

            <div class="card-body p-4">
                <form>
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="dispositivo" class="form-label fw-semibold">Dispositivo afectado *</label>
                            <select id="dispositivo" name="dispositivo" class="form-select" required>
                                <option>Router principal — 192.168.1.1</option>
                                <option>Switch planta baja — 192.168.1.12</option>
                                <option>AP recepción — 192.168.1.25</option>
                                <option>PC administración — 192.168.1.50</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="fecha" class="form-label fw-semibold">Fecha de la incidencia *</label>
                            <input id="fecha" name="fecha" type="date" class="form-control" value="2026-11-28" required>
                        </div>

                        <div class="col-12">
                            <label for="titulo" class="form-label fw-semibold">Título de la falla *</label>
                            <input id="titulo" name="titulo" type="text" class="form-control" value="Intermitencia en la conexión a Internet" maxlength="150" required>
                        </div>

                        <div class="col-12">
                            <label for="descripcion" class="form-label fw-semibold">Descripción de la falla *</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="4" maxlength="250" required>La conexión se interrumpe por momentos en los equipos conectados al router.</textarea>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="categoria" class="form-label fw-semibold">Tipo o categoría *</label>
                            <select id="categoria" name="categoria" class="form-select" required>
                                <option selected>Conectividad</option>
                                <option>Hardware</option>
                                <option>Rendimiento</option>
                                <option>Seguridad</option>
                                <option>Otra</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="prioridad" class="form-label fw-semibold">Prioridad</label>
                            <select id="prioridad" name="prioridad" class="form-select">
                                <option selected>Media</option>
                                <option>Baja</option>
                                <option>Alta</option>
                                <option>Crítica</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="estado" class="form-label fw-semibold">Estado *</label>
                            <select id="estado" name="estado" class="form-select" required>
                                <option selected>Pendiente</option>
                                <option>En atención</option>
                                <option>Solucionada</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 border-top mt-4 pt-4">
                        <span class="small text-secondary">Prototipo visual: los cambios no se guardarán.</span>
                        <div class="d-flex gap-2">
                            <a href="<?= $urlIncidencias ?>" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmacionVisual">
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

<div class="modal fade" id="confirmacionVisual" tabindex="-1" aria-labelledby="confirmacionVisualTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="confirmacionVisualTitulo">Confirmación visual</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                Esta maqueta muestra el paso de confirmación. No se actualizaron ni almacenaron datos.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
