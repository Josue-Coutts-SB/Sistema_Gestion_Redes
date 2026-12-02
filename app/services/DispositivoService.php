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
        return $this->getRepository()->findAll();
    }

    public function obtenerPorId(string|int $id): ?array
    {
        $dispositivo = $this->getRepository()->findById((string)$id);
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
        $this->validarDatos($data);

        $ip = trim((string)($data['dis_ip'] ?? $data['ip'] ?? ''));

        // Validar unicidad de IP
        $existente = $this->getRepository()->findByIp($ip);
        if ($existente) {
            $nombreExistente = $existente['dis_nombre'] ?? $existente['dis_id'];
            throw new InvalidArgumentException("La dirección IP '{$ip}' ya está asignada al dispositivo '{$nombreExistente}'.");
        }

        // Asignar estado por defecto si no viene
        if (empty($data['dis_stat']) && empty($data['estado'])) {
            $data['dis_stat'] = '1';
        }

        $id = $this->getRepository()->create($data);
        return $this->getRepository()->findById($id);
    }

    /**
     * HU2: Actualizar Dispositivo
     */
    public function actualizar(string|int $id, array $data): array
    {
        $id = (string)$id;
        $dispositivoActual = $this->obtenerPorId($id);
        $this->validarDatos($data);

        $ip = trim((string)($data['dis_ip'] ?? $data['ip'] ?? ''));

        // Si la IP cambió, verificar que la nueva IP no esté tomada por otro dispositivo
        if ($ip !== ($dispositivoActual['dis_ip'] ?? '')) {
            $existente = $this->getRepository()->findByIp($ip);
            if ($existente && (string)$existente['dis_id'] !== $id) {
                throw new InvalidArgumentException("La dirección IP '{$ip}' ya está en uso por otro dispositivo.");
            }
        }

        // Mantener valores actuales si no se envían nuevos en campos opcionales
        if (!isset($data['dis_stat']) && !isset($data['estado'])) {
            $data['dis_stat'] = $dispositivoActual['dis_stat'];
        }
        if (!isset($data['dis_img']) && !isset($data['imagen'])) {
            $data['dis_img'] = $dispositivoActual['dis_img'];
        }
        if (!isset($data['dis_ubi']) && !isset($data['ubicacion'])) {
            $data['dis_ubi'] = $dispositivoActual['dis_ubi'];
        }

        $this->getRepository()->update($id, $data);
        return $this->getRepository()->findById($id);
    }

    public function eliminar(string|int $id): bool
    {
        $this->obtenerPorId((string)$id);
        return $this->getRepository()->delete((string)$id);
    }

    public function obtenerMetricas(): array
    {
        return $this->getRepository()->getMetricas();
    }

    private function validarDatos(array $data): void
    {
        $nombre = trim((string)($data['dis_nombre'] ?? $data['nombre'] ?? ''));
        if ($nombre === '') {
            throw new InvalidArgumentException("El nombre del dispositivo es obligatorio.");
        }

        $ip = trim((string)($data['dis_ip'] ?? $data['ip'] ?? ''));
        if ($ip === '') {
            throw new InvalidArgumentException("La dirección IP es obligatoria.");
        }

        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            throw new InvalidArgumentException("La dirección IP '{$ip}' no tiene un formato válido (IPv4 o IPv6).");
        }

        $macRaw = $data['dis_mac'] ?? $data['mac'] ?? '';
        if (!empty($macRaw)) {
            $mac = trim((string)$macRaw);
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
