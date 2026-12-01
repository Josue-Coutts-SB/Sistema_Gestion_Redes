<?php

namespace App\Services;

use App\Exceptions\ValidationException;
use App\Repositories\DispositivoRepository;
use InvalidArgumentException;

class DispositivoService
{
    private ?DispositivoRepository $repository;

    public function __construct(?DispositivoRepository $repository = null)
    {
        $this->repository = $repository;
    }

    public function obtenerTodos(): array
    {
        return $this->getRepository()->findAllRegistrados();
    }

    public function obtenerPorId(int $id): ?array
    {
        $dispositivo = $this->getRepository()->findById($id);
        if (!$dispositivo) {
            throw new InvalidArgumentException("El dispositivo con ID {$id} no fue encontrado.");
        }
        return $dispositivo;
    }

    /**
     * HU1: Registrar Dispositivo
     */
    public function registrar(array $data): array
    {
        $normalized = $this->validarRegistro($data);
        return $this->getRepository()->createWithInitialMonitoring($normalized);
    }

    /**
     * HU2: Actualizar Dispositivo
     */
    public function actualizar(int $id, array $data): array
    {
        $dispositivoActual = $this->obtenerPorId($id);
        $this->validarDatos($data);

        // Si la IP cambió, verificar que la nueva IP no esté tomada por otro dispositivo
        if ($data['ip'] !== $dispositivoActual['ip']) {
            $existente = $this->getRepository()->findByIp($data['ip']);
            if ($existente && (int)$existente['id'] !== $id) {
                throw new InvalidArgumentException("La dirección IP '{$data['ip']}' ya está en uso por otro dispositivo.");
            }
        }

        // Mantener estado actual si no se proporciona nuevo
        if (empty($data['estado'])) {
            $data['estado'] = $dispositivoActual['estado'];
        }

        $this->getRepository()->update($id, $data);
        return $this->getRepository()->findById($id);
    }

    public function eliminar(int $id): bool
    {
        $this->obtenerPorId($id);
        return $this->getRepository()->delete($id);
    }

    public function obtenerMetricas(): array
    {
        return $this->getRepository()->getMetricas();
    }

    private function validarDatos(array $data): void
    {
        if (empty(trim($data['nombre'] ?? ''))) {
            throw new InvalidArgumentException("El nombre del dispositivo es obligatorio.");
        }

        if (empty(trim($data['ip'] ?? ''))) {
            throw new InvalidArgumentException("La dirección IP es obligatoria.");
        }

        $ip = trim($data['ip']);
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            throw new InvalidArgumentException("La dirección IP '{$ip}' no tiene un formato válido (IPv4 o IPv6).");
        }

        if (!empty($data['mac'])) {
            $mac = trim($data['mac']);
            if (!filter_var($mac, FILTER_VALIDATE_MAC)) {
                throw new InvalidArgumentException("La dirección MAC '{$mac}' no tiene un formato válido (ej: 00:1A:2B:3C:4D:5E).");
            }
        }
    }

    private function validarRegistro(array $data): array
    {
        $errors = [];
        $required = ['nombre', 'tipo', 'ip', 'ubicacion'];
        $normalized = [];

        foreach ($required as $field) {
            $value = $data[$field] ?? null;
            $normalized[$field] = is_string($value) ? trim($value) : '';
            if ($normalized[$field] === '') {
                $errors[$field] = "El campo {$field} es obligatorio.";
            }
        }

        if ($normalized['tipo'] !== '' && !in_array($normalized['tipo'], ['PC', 'SW', 'LA', 'RO', 'AP'], true)) {
            $errors['tipo'] = 'El tipo debe ser uno de los códigos PC, SW, LA, RO o AP.';
        }

        if ($normalized['ip'] !== '' && filter_var($normalized['ip'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            $errors['ip'] = 'La dirección IP debe tener un formato IPv4 válido.';
        }

        $optionalFields = [
            'dis_mac' => ['mac', 'dis_mac'],
            'dis_sisop' => ['sisop', 'dis_sisop'],
            'dis_obs' => ['obs', 'dis_obs', 'descripcion'],
            'dis_img' => ['img', 'dis_img'],
        ];

        foreach ($optionalFields as $destination => $sources) {
            $value = null;
            foreach ($sources as $source) {
                if (array_key_exists($source, $data)) {
                    $value = $data[$source];
                    break;
                }
            }

            if ($value !== null && !is_string($value)) {
                $errors[$destination] = "El campo {$destination} debe ser texto.";
                continue;
            }

            $normalized[$destination] = is_string($value) && trim($value) !== ''
                ? trim($value)
                : null;
        }

        if ($errors) {
            throw new ValidationException($errors);
        }

        return $normalized;
    }

    private function getRepository(): DispositivoRepository
    {
        if ($this->repository === null) {
            $this->repository = new DispositivoRepository();
        }

        return $this->repository;
    }
}
