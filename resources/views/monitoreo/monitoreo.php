<?php
$tituloPagina = $titulo ?? 'Monitoreo - Sistema de Gestión de Redes';
$paginaActual = 'monitoreo';
include __DIR__ . '/../layouts/sidebar.php';
?>

<div class="flex-grow-1 d-flex flex-column">
    <?php include __DIR__ . '/../layouts/header.php'; ?>

    <main class="container-fluid p-4 flex-grow-1">
        <div class="mb-3">
            <h1 class="h5 fw-bold mb-1">Monitoreo</h1>
            <p class="text-secondary small mb-0">
                Revisa el estado de tus dispositivos y accede a acciones rápidas desde una vista clara y organizada.
            </p>
        </div>

        <div class="table-responsive rounded-4 shadow-sm">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th scope="col" class="py-2">Estado</th>
                        <th scope="col" class="py-2">IP</th>
                        <th scope="col" class="py-2">Área</th>
                        <th scope="col" class="py-2">Nombre del equipo</th>
                        <th scope="col" class="py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($fila = 0; $fila < 7; $fila++): ?>
                        <tr>
                            <td class="small text-secondary py-3">
                                <span class="text-primary-emphasis me-1">•</span>Sin datos
                            </td>
                            <td class="text-secondary py-3">—</td>
                            <td class="text-secondary py-3">—</td>
                            <td class="text-secondary py-3">—</td>
                            <td class="text-secondary py-3">—</td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</div>
</body>
</html>