<?php

namespace App\Controllers\Api;

use App\Exceptions\ValidationException;
use App\Services\DispositivoService;
use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use JsonException;
use Throwable;

class DispositivoApiController extends BaseApiController
{
    private ?DispositivoService $service;

    public function __construct(?DispositivoService $service = null)
    {
        $this->service = $service;
    }

    /**
     * Listar todos los dispositivos
     * GET /api/dispositivos
     */
    public function index(Request $request, Response $response): Response
    {
        try {
            $dispositivos = $this->getService()->obtenerTodos();
            return $this->json($response, $dispositivos);
        } catch (Throwable $e) {
            return $this->error($response, $e->getMessage(), 500);
        }
    }

    /**
     * Obtener un dispositivo por ID
     * GET /api/dispositivos/{id}
     */
    public function show(Request $request, Response $response, array $args): Response
    {
        try {
            $id = trim((string)$args['id']);
            $dispositivo = $this->getService()->obtenerPorId($id);
            return $this->json($response, $dispositivo);
        } catch (Throwable $e) {
            return $this->error($response, $e->getMessage(), 404);
        }
    }

    /**
     * HU1: Registrar Dispositivo
     * POST /api/dispositivos
     */
    public function create(Request $request, Response $response): Response
    {
        try {
            $body = $request->getBody();
            if ($body->isSeekable()) {
                $body->rewind();
            }

            $rawBody = trim($body->getContents());
            if ($rawBody === '') {
                return $this->createJson($response, [
                    'status' => 'error',
                    'message' => 'El cuerpo de la petición no puede estar vacío.',
                    'errors' => null,
                ], 400);
            }

            try {
                $decoded = json_decode($rawBody, false, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                return $this->createJson($response, [
                    'status' => 'error',
                    'message' => 'El cuerpo de la petición contiene JSON mal formado.',
                    'errors' => null,
                ], 400);
            }

            if (!$decoded instanceof \stdClass) {
                return $this->createJson($response, [
                    'status' => 'error',
                    'message' => 'El cuerpo de la petición debe ser un objeto JSON.',
                    'errors' => null,
                ], 400);
            }

            $data = get_object_vars($decoded);
            $nuevo = $this->getService()->registrar($data);
            return $this->createJson($response, [
                'status' => 'success',
                'message' => 'Dispositivo registrado con éxito.',
                'data' => $nuevo,
            ], 201);
        } catch (ValidationException $e) {
            return $this->createJson($response, [
                'status' => 'error',
                'message' => $e->getMessage(),
                'errors' => $e->getErrors(),
            ], 422);
        } catch (InvalidArgumentException $e) {
            return $this->createJson($response, [
                'status' => 'error',
                'message' => $e->getMessage(),
                'errors' => null,
            ], 422);
        } catch (Throwable $e) {
            return $this->createJson($response, [
                'status' => 'error',
                'message' => 'No se pudo registrar el dispositivo: ' . $e->getMessage(),
                'errors' => null,
            ], 500);
        }
    }

    private function createJson(Response $response, array $payload, int $status): Response
    {
        $response->getBody()->write(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($status);
    }

    /**
     * HU2: Actualizar Dispositivo
     * PUT /api/dispositivos/{id}
     */
    public function update(Request $request, Response $response, array $args): Response
    {
        try {
            $id = trim((string)$args['id']);
            $data = (array)($request->getParsedBody() ?? []);
            $actualizado = $this->getService()->actualizar($id, $data);
            return $this->json($response, [
                'mensaje' => 'Dispositivo actualizado con éxito.',
                'dispositivo' => $actualizado
            ], 200);
        } catch (Throwable $e) {
            return $this->error($response, $e->getMessage(), 422);
        }
    }

    /**
     * Eliminar Dispositivo
     * DELETE /api/dispositivos/{id}
     */
    public function delete(Request $request, Response $response, array $args): Response
    {
        try {
            $id = trim((string)$args['id']);
            $this->getService()->eliminar($id);
            return $this->json($response, [
                'mensaje' => "Dispositivo con ID {$id} eliminado correctamente."
            ], 200);
        } catch (Throwable $e) {
            return $this->error($response, $e->getMessage(), 400);
        }
    }

    /**
     * Obtener métricas rápidas de dispositivos
     * GET /api/dispositivos/metricas
     */
    public function metrics(Request $request, Response $response): Response
    {
        try {
            $metricas = $this->getService()->obtenerMetricas();
            return $this->json($response, $metricas);
        } catch (Throwable $e) {
            return $this->error($response, $e->getMessage(), 500);
        }
    }

    private function getService(): DispositivoService
    {
        if ($this->service === null) {
            $this->service = new DispositivoService();
        }

        return $this->service;
    }
}
