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

    public function obtenerPorId(int $id): ?array
    {
        $incidencia = $this->incidenciaRepo->findById($id);
        if (!$incidencia) {
            throw new InvalidArgumentException("La incidencia con ID {$id} no fue encontrada.");
        }
        return $incidencia;
    }

    public function obtenerPorDispositivo(int $dispositivoId): array
    {
        return $this->incidenciaRepo->findPorDispositivo($dispositivoId);
    }

    /**
     * HU4: Registro de Incidencias
     */
    public function registrar(array $data): array
    {
        if (empty($data['dispositivo_id'])) {
            throw new InvalidArgumentException("Debe seleccionar un dispositivo afectado.");
        }

        $dispId = (int)$data['dispositivo_id'];
        $dispositivo = $this->dispositivoRepo->findById($dispId);
        if (!$dispositivo) {
            throw new InvalidArgumentException("El dispositivo seleccionado (ID: {$dispId}) no existe.");
        }

        if (empty(trim($data['titulo'] ?? ''))) {
            throw new InvalidArgumentException("El título de la incidencia es obligatorio.");
        }

        if (empty(trim($data['descripcion'] ?? ''))) {
            throw new InvalidArgumentException("La descripción de la incidencia es obligatoria.");
        }

        $gravedadesPermitidas = ['baja', 'media', 'alta', 'critica'];
        $gravedad = strtolower(trim($data['gravedad'] ?? 'media'));
        if (!in_array($gravedad, $gravedadesPermitidas, true)) {
            $gravedad = 'media';
        }
        $data['gravedad'] = $gravedad;

        if (empty($data['estado'])) {
            $data['estado'] = 'abierta';
        }

        $id = $this->incidenciaRepo->create($data);
        return $this->incidenciaRepo->findById($id);
    }

<<<<<<< Updated upstream
    public function actualizarEstado(int $id, string $estado): array
=======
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

        $estado = trim((string)($data['incid_stat'] ?? $data['estado'] ?? $actual['incid_stat'] ?? '1'));
        if ($estado === '') {
            throw new InvalidArgumentException("El estado de incidencia es obligatorio.");
        }

        $esResuelta = in_array(strtoupper(substr($estado, 0, 1)), ['3', 'R', 'S', 'T'], true);
        $fechaSolucion = $data['incid_fesol'] ?? $data['fecha_cierre'] ?? null;
        if ($esResuelta && ($fechaSolucion === null || trim((string)$fechaSolucion) === '')) {
            $fechaSolucion = $actual['incid_fesol'] ?: date('Y-m-d H:i:s');
        } elseif (!$esResuelta) {
            $fechaSolucion = null;
        }

        $payload = [
            'dis_id'          => $dispId,
            'incid_titulo'    => $titulo,
            'incid_desc'      => $descripcion,
            'incid_tipo'      => $data['incid_tipo'] ?? $data['tipo'] ?? $data['categoria'] ?? $actual['incid_tipo'] ?? null,
            'incid_prioridad' => $data['incid_prioridad'] ?? $data['prioridad'] ?? $data['gravedad'] ?? $actual['incid_prioridad'] ?? 'MD',
            'incid_stat'      => $estado,
            'incid_origen'    => $data['incid_origen'] ?? $data['origen'] ?? $actual['incid_origen'] ?? 'M',
            'incid_feing'     => $data['incid_feing'] ?? $actual['incid_feing'] ?? date('Y-m-d H:i:s'),
            'incid_fesol'     => $fechaSolucion,
        ];

        $this->incidenciaRepo->update($id, $payload);
        return $this->incidenciaRepo->findById($id);
    }

    public function actualizarEstado(string|int $id, string $estado): array
>>>>>>> Stashed changes
    {
        $this->obtenerPorId($id);

        $estadosValidos = ['abierta', 'en_proceso', 'resuelta'];
        if (!in_array($estado, $estadosValidos, true)) {
            throw new InvalidArgumentException("Estado de incidencia inválido. Permitidos: " . implode(', ', $estadosValidos));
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
