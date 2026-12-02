<?php

namespace App\Services;

use App\Repositories\DispositivoRepository;
use App\Repositories\IncidenciaRepository;
use InvalidArgumentException;

class IncidenciaService
{
    private IncidenciaRepository $incidenciaRepo;
    private DispositivoRepository $dispositivoRepo;

    public function __construct(
        ?IncidenciaRepository $incidenciaRepo = null,
        ?DispositivoRepository $dispositivoRepo = null
    ) {
        $this->incidenciaRepo = $incidenciaRepo ?? new IncidenciaRepository();
        $this->dispositivoRepo = $dispositivoRepo ?? new DispositivoRepository();
    }

    public function obtenerTodas(): array
    {
        return $this->incidenciaRepo->findAll();
    }

    public function obtenerPorId(string|int $id): ?array
    {
        $incidencia = $this->incidenciaRepo->findById((string)$id);
        if (!$incidencia) {
            throw new InvalidArgumentException("La incidencia con ID {$id} no fue encontrada.");
        }
        return $incidencia;
    }

    public function obtenerPorDispositivo(string|int $dispositivoId): array
    {
        return $this->incidenciaRepo->findPorDispositivo((string)$dispositivoId);
    }

    /**
     * HU4: Registro de Incidencias
     */
    public function registrar(array $data): array
    {
        $dispId = trim((string)($data['dis_id'] ?? $data['dispositivo_id'] ?? ''));
        if ($dispId === '') {
            throw new InvalidArgumentException("Debe seleccionar un dispositivo afectado.");
        }

        $dispositivo = $this->dispositivoRepo->findById($dispId);
        if (!$dispositivo) {
            throw new InvalidArgumentException("El dispositivo seleccionado (ID: {$dispId}) no existe.");
        }

        $titulo = trim((string)($data['incid_titulo'] ?? $data['titulo'] ?? ''));
        if ($titulo === '') {
            throw new InvalidArgumentException("El título de la incidencia es obligatorio.");
        }

        $descripcion = trim((string)($data['incid_desc'] ?? $data['descripcion'] ?? ''));
        if ($descripcion === '') {
            throw new InvalidArgumentException("La descripción de la incidencia es obligatoria.");
        }

        $id = $this->incidenciaRepo->create($data);
        return $this->incidenciaRepo->findById($id);
    }

    public function actualizar(string|int $id, array $data): array
    {
        $id = trim((string)$id);
        $actual = $this->obtenerPorId($id);

        $dispId = trim((string)($data['dis_id'] ?? $data['dispositivo_id'] ?? $actual['dis_id'] ?? ''));
        if ($dispId === '') {
            throw new InvalidArgumentException("Debe seleccionar un dispositivo afectado.");
        }

        $dispositivo = $this->dispositivoRepo->findById($dispId);
        if (!$dispositivo) {
            throw new InvalidArgumentException("El dispositivo seleccionado (ID: {$dispId}) no existe.");
        }

        $titulo = trim((string)($data['incid_titulo'] ?? $data['titulo'] ?? ''));
        if ($titulo === '') {
            throw new InvalidArgumentException("El título de la incidencia es obligatorio.");
        }

        $descripcion = trim((string)($data['incid_desc'] ?? $data['descripcion'] ?? ''));
        if ($descripcion === '') {
            throw new InvalidArgumentException("La descripción de la incidencia es obligatoria.");
        }

        $estado = strtoupper(trim((string)($data['incid_stat'] ?? $data['estado'] ?? $actual['incid_stat'] ?? 'P')));
        $esCerrada = in_array($estado, ['T', 'C', '3', 'R', 'S', '0'], true);

        $payload = [
            'dis_id'          => $dispId,
            'incid_titulo'    => $titulo,
            'incid_desc'      => $descripcion,
            'incid_tipo'      => $data['incid_tipo'] ?? $data['tipo'] ?? $data['categoria'] ?? $actual['incid_tipo'] ?? null,
            'incid_prioridad' => $data['incid_prioridad'] ?? $data['prioridad'] ?? $data['gravedad'] ?? $actual['incid_prioridad'] ?? 'MD',
            'incid_stat'      => $estado,
            'incid_origen'    => $data['incid_origen'] ?? $data['origen'] ?? $actual['incid_origen'] ?? 'M',
            'incid_fesol'     => $esCerrada
                ? ($data['incid_fesol'] ?? $actual['incid_fesol'] ?? date('Y-m-d H:i:s'))
                : null,
        ];

        $this->incidenciaRepo->update($id, $payload);
        return $this->incidenciaRepo->findById($id);
    }

    public function actualizarEstado(string|int $id, string $estado): array
    {
        $id = (string)$id;
        $this->obtenerPorId($id);

        if (trim($estado) === '') {
            throw new InvalidArgumentException("El estado de incidencia es obligatorio.");
        }

        $this->incidenciaRepo->cambiarEstado($id, $estado);
        return $this->incidenciaRepo->findById($id);
    }

    public function eliminar(string|int $id): bool
    {
        $id = trim((string)$id);
        $this->obtenerPorId($id);

        if (!$this->incidenciaRepo->delete($id)) {
            throw new InvalidArgumentException("La incidencia con ID {$id} no fue encontrada.");
        }

        return true;
    }

    public function obtenerMetricas(): array
    {
        return $this->incidenciaRepo->getMetricas();
    }

    public function obtenerSiguienteId(): string
    {
        return $this->incidenciaRepo->generateNextId();
    }
}
