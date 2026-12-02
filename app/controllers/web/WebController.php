<?php

namespace App\Controllers\Web;

use App\Services\DispositivoService;
use App\Services\IncidenciaService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Throwable;

class WebController
{
    /**
     * Vista de Dashboard general
     */
    public function dashboard(Request $request, Response $response): Response
    {
        return $this->render($response, 'dashboard/dashboard', [
            'titulo' => 'Panel Principal - Gestión de Red'
        ]);
    }

    /**
     * Vista para HU1 y HU2: Registrar y Actualizar Dispositivos
     */
    public function dispositivos(Request $request, Response $response): Response
    {
        return $this->render($response, 'dispositivos/dispositivos', [
            'titulo' => 'Gestión de Dispositivos de Red'
        ]);
    }

    public function nuevoDispositivo(Request $request, Response $response): Response
    {
        return $this->render($response, 'dispositivos/formAgregarDispositivos', [
            'titulo' => 'Agregar Dispositivo - Gestión de Red'
        ]);
    }

    public function editarDispositivo(Request $request, Response $response): Response
    {
        $id = trim((string)($request->getQueryParams()['id'] ?? ''));
        if ($id === '' || strlen($id) > 5 || !preg_match('/^[A-Za-z0-9_-]+$/', $id)) {
            $response->getBody()->write('Se requiere un ID de dispositivo válido.');
            return $response->withStatus(400);
        }

        return $this->render($response, 'dispositivos/formActualizarDispositivos', [
            'titulo' => 'Actualizar Dispositivo - Gestión de Red',
            'deviceId' => $id,
        ]);
    }

    /**
     * Vista para HU3: Monitoreo en Tiempo Real
     */
    public function monitoreo(Request $request, Response $response): Response
    {
        return $this->render($response, 'monitoreo/monitoreo', [
            'titulo' => 'Monitoreo en Tiempo Real de la Red'
        ]);
    }

    /**
     * Vista para HU4: Registro y Control de Incidencias
     */
    public function incidencias(Request $request, Response $response): Response
    {
        return $this->render($response, 'incidencias/incidencias', [
            'titulo' => 'Registro de Incidencias'
        ]);
    }

    /**
     * Vista de formulario para registrar una nueva incidencia (HU4)
     */
    public function nuevaIncidencia(Request $request, Response $response): Response
    {
        $incidId = '';
        $dispositivos = [];

        try {
            $incidenciaService = new IncidenciaService();
            $incidId = $incidenciaService->obtenerSiguienteId();
        } catch (Throwable) {
            $incidId = '';
        }

        try {
            $dispositivoService = new DispositivoService();
            $dispositivos = $dispositivoService->obtenerTodos();
        } catch (Throwable) {
            $dispositivos = [];
        }

        return $this->render($response, 'incidencias/formAgregarIncidencias', [
            'titulo' => 'Registrar Incidencia - Gestión de Red',
            'incidId' => $incidId,
            'dispositivos' => $dispositivos,
        ]);
    }

    /**
     * Vista de formulario para actualizar una incidencia (HU4)
     */
    public function editarIncidencia(Request $request, Response $response): Response
    {
        $id = trim((string)($request->getQueryParams()['id'] ?? ''));
        if ($id === '' || strlen($id) > 10 || !preg_match('/^[A-Za-z0-9_-]+$/', $id)) {
            $response->getBody()->write('Se requiere un ID de incidencia válido.');
            return $response->withStatus(400);
        }

        $incidencia = null;
        $dispositivos = [];
        $errorCarga = '';

        try {
            $incidenciaService = new IncidenciaService();
            $incidencia = $incidenciaService->obtenerPorId($id);
        } catch (Throwable $e) {
            $errorCarga = $e->getMessage();
        }

        try {
            $dispositivoService = new DispositivoService();
            $dispositivos = $dispositivoService->obtenerTodos();
        } catch (Throwable) {
            $dispositivos = [];
        }

        return $this->render($response, 'incidencias/formActualizarIncidencias', [
            'titulo' => 'Actualizar Incidencia - Gestión de Red',
            'incidenciaId' => $id,
            'incidencia' => $incidencia,
            'dispositivos' => $dispositivos,
            'errorCarga' => $errorCarga,
        ]);
    }

    private function render(Response $response, string $vista, array $datos = []): Response
    {
        $archivoVista = __DIR__ . "/../../../resources/views/{$vista}.php";

        if (!file_exists($archivoVista)) {
            $response->getBody()->write("Error: Vista '{$vista}' no encontrada.");
            return $response->withStatus(404);
        }

        // Extraer variables para la vista
        extract($datos);

        ob_start();
        require $archivoVista;
        $html = ob_get_clean();

        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html; charset=UTF-8');
    }
}
