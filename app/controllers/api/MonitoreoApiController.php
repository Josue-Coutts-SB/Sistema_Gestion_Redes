<?php

namespace App\Controllers\Api;

use App\Services\MonitoreoService;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Throwable;

class MonitoreoApiController extends BaseApiController
{
    private MonitoreoService $service;

    public function __construct(?MonitoreoService $service = null)
    {
        $this->service = $service ?? new MonitoreoService();
    }

    /**
     * HU3: Monitoreo en tiempo real de todos los dispositivos.
     * POST /api/monitoreo/ping-all
     */
    public function pingAll(Request $request, Response $response): Response
    {
        try {
            $resultado = $this->service->monitorearTodos();
            $total = (int)($resultado['total_verificados'] ?? 0);
            $errores = count($resultado['errores'] ?? []);

            $mensaje = $errores > 0
                ? "Escaneo de red completado: {$total} equipo(s) verificado(s) y {$errores} omitido(s) por datos incompletos."
                : "Escaneo de red completado: {$total} equipo(s) verificado(s) correctamente.";

            return $this->responder($response, $resultado, $mensaje);
        } catch (Throwable $e) {
            return $this->responderError($response, 'No se pudo escanear la red: ' . $e->getMessage(), 500);
        }
    }

    /**
     * HU3: Monitoreo en tiempo real de un dispositivo individual (Ping bajo demanda).
     * POST /api/monitoreo/ping/{id}
     */
    public function ping(Request $request, Response $response, array $args): Response
    {
        $id = trim((string)($args['id'] ?? ''));

        try {
            $resultado = $this->service->pingDispositivo($id);
            $mensaje = $resultado['detalles'] ?? "Dispositivo {$id} verificado.";
            return $this->responder($response, $resultado, $mensaje);
        } catch (InvalidArgumentException $e) {
            return $this->responderError($response, $e->getMessage(), 422);
        } catch (Throwable $e) {
            return $this->responderError($response, 'No se pudo comprobar el dispositivo: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Historial general de monitoreo reciente.
     * GET /api/monitoreo/historial
     */
    public function historial(Request $request, Response $response): Response
    {
        try {
            $params = $request->getQueryParams();
            $limit = isset($params['limit']) ? (int)$params['limit'] : 20;
            $historial = $this->service->obtenerUltimosMonitoreos($limit);
            return $this->responder($response, $historial, 'Historial de monitoreo obtenido.');
        } catch (Throwable $e) {
            return $this->responderError($response, $e->getMessage(), 500);
        }
    }

    /**
     * Historial de monitoreo para un dispositivo específico.
     * GET /api/monitoreo/dispositivo/{id}
     */
    public function historialDispositivo(Request $request, Response $response, array $args): Response
    {
        $id = trim((string)($args['id'] ?? ''));

        try {
            $historial = $this->service->obtenerHistorialDispositivo($id);
            return $this->responder($response, $historial, "Historial del dispositivo {$id} obtenido.");
        } catch (InvalidArgumentException $e) {
            return $this->responderError($response, $e->getMessage(), 422);
        } catch (Throwable $e) {
            return $this->responderError($response, $e->getMessage(), 500);
        }
    }

    /**
     * Respuesta JSON estandarizada con mensaje de retorno.
     */
    private function responder(Response $response, mixed $data, ?string $message = null, int $status = 200): Response
    {
        $payload = json_encode([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $response->getBody()->write($payload);
        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($status);
    }

    /**
     * Respuesta JSON de error estandarizada.
     */
    private function responderError(Response $response, string $message, int $status): Response
    {
        $payload = json_encode([
            'success' => false,
            'message' => $message,
            'data'    => null,
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        $response->getBody()->write($payload);
        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($status);
    }
}
