<?php

namespace App\Services;

use App\Exceptions\ValidationException;
use App\Repositories\DispositivoRepository;
use InvalidArgumentException;
use OutOfBoundsException;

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

    public function obtenerPorId(string|int $id): array
    {
        $id = $this->normalizarId($id);
        $dispositivo = $this->getRepository()->findById($id);
        if (!$dispositivo) {
            throw new OutOfBoundsException("El dispositivo con ID {$id} no fue encontrado.");
        }
        return $dispositivo;
    }

    public function registrar(array $data): array
    {
        $datos = $this->normalizarDatos($data, true);
        $existente = $this->getRepository()->findByIp($datos['dis_ip']);
        if ($existente) {
            throw new ValidationException([
                'dis_ip' => ["La dirección IP '{$datos['dis_ip']}' ya está asignada a otro dispositivo."],
            ]);
        }

        $datos['dis_stat'] = $datos['dis_stat'] ?: '2';
        $id = $this->getRepository()->create($datos);
        return $this->obtenerPorId($id);
    }

    public function actualizar(string|int $id, array $data): array
    {
        $id = $this->normalizarId($id);
        $actual = $this->obtenerPorId($id);
        $this->validarCamposSoloLectura($data, $actual);
        $datos = $this->normalizarDatos($data, false);

        if ($datos['dis_ip'] !== ($actual['dis_ip'] ?? '')) {
            $existente = $this->getRepository()->findByIp($datos['dis_ip']);
            if ($existente && (string)$existente['dis_id'] !== $id) {
                throw new ValidationException([
                    'dis_ip' => ["La dirección IP '{$datos['dis_ip']}' ya pertenece a otro dispositivo."],
                ]);
            }
        }

        foreach (['dis_mac', 'dis_sisop', 'dis_obs', 'dis_stat', 'dis_img', 'dis_ubi'] as $campo) {
            if (!$datos['_enviado'][$campo]) {
                $datos[$campo] = $actual[$campo] ?? null;
            }
        }

        $this->getRepository()->update($id, $datos);
        return $this->obtenerPorId($id);
    }

    public function eliminar(string|int $id): bool
    {
        $id = $this->normalizarId($id);
        $this->obtenerPorId($id);
        if (!$this->getRepository()->delete($id)) {
            throw new OutOfBoundsException("El dispositivo con ID {$id} no fue encontrado.");
        }
        return true;
    }

    public function obtenerMetricas(): array
    {
        return $this->getRepository()->getMetricas();
    }

    private function normalizarDatos(array $data, bool $requiereTipo): array
    {
        $campos = [
            'dis_nombre' => $data['dis_nombre'] ?? null,
            'dis_ip' => $data['dis_ip'] ?? null,
            'dis_tipo' => $data['dis_tipo'] ?? null,
            'dis_mac' => $data['dis_mac'] ?? null,
            'dis_sisop' => $data['dis_sisop'] ?? null,
            'dis_obs' => $data['dis_obs'] ?? null,
            'dis_stat' => $data['dis_stat'] ?? null,
            'dis_img' => $data['dis_img'] ?? null,
            'dis_ubi' => $data['dis_ubi'] ?? null,
        ];
        $enviado = [];
        foreach (array_keys($campos) as $campo) {
            $enviado[$campo] = array_key_exists($campo, $data);
            $campos[$campo] = is_string($campos[$campo]) ? trim($campos[$campo]) : $campos[$campo];
        }

        $errors = [];
        if ($campos['dis_nombre'] === null || $campos['dis_nombre'] === '') {
            $errors['dis_nombre'] = ['El nombre del dispositivo es obligatorio.'];
        } elseif ($this->longitud($campos['dis_nombre']) > 100) {
            $errors['dis_nombre'] = ['El nombre no puede superar 100 caracteres.'];
        }

        if ($campos['dis_ip'] === null || $campos['dis_ip'] === '') {
            $errors['dis_ip'] = ['La dirección IP es obligatoria.'];
        } elseif (filter_var($campos['dis_ip'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            $errors['dis_ip'] = ['La dirección IP debe tener un formato IPv4 válido.'];
        } elseif ($this->longitud($campos['dis_ip']) > 50) {
            $errors['dis_ip'] = ['La dirección IP no puede superar 50 caracteres.'];
        }

        if ($requiereTipo && !in_array($campos['dis_tipo'], ['PC', 'SW', 'LA', 'RO', 'AP'], true)) {
            $errors['dis_tipo'] = ['El tipo debe ser uno de: PC, SW, LA, RO o AP.'];
        }

        if ($requiereTipo || $enviado['dis_ubi']) {
            if ($campos['dis_ubi'] === null || $campos['dis_ubi'] === '') {
                $errors['dis_ubi'] = ['La ubicación del dispositivo es obligatoria.'];
            } elseif ($this->longitud($campos['dis_ubi']) > 100) {
                $errors['dis_ubi'] = ['La ubicación no puede superar 100 caracteres.'];
            }
        }

        if ($campos['dis_mac'] !== null && $campos['dis_mac'] !== '') {
            if (filter_var($campos['dis_mac'], FILTER_VALIDATE_MAC) === false) {
                $errors['dis_mac'] = ['La dirección MAC no tiene un formato válido.'];
            } elseif ($this->longitud($campos['dis_mac']) > 20) {
                $errors['dis_mac'] = ['La dirección MAC no puede superar 20 caracteres.'];
            }
        } else {
            $campos['dis_mac'] = null;
        }

        foreach (['dis_sisop' => 100, 'dis_obs' => 250, 'dis_img' => 350] as $campo => $maximo) {
            if ($campos[$campo] !== null && $this->longitud($campos[$campo]) > $maximo) {
                $errors[$campo] = ["El campo {$campo} no puede superar {$maximo} caracteres."];
            }
        }

        if ($enviado['dis_stat'] && $campos['dis_stat'] !== null && $campos['dis_stat'] !== ''
            && !in_array($campos['dis_stat'], ['0', '1', '2'], true)) {
            $errors['dis_stat'] = ['El estado debe ser 0, 1 o 2.'];
        }

        if ($errors) {
            throw new ValidationException($errors);
        }

        foreach (['dis_sisop', 'dis_obs', 'dis_img'] as $campo) {
            if ($campos[$campo] === '') {
                $campos[$campo] = null;
            }
        }
        if ($campos['dis_stat'] === '') {
            $campos['dis_stat'] = null;
        }

        $campos['_enviado'] = $enviado;
        return $campos;
    }

    private function validarCamposSoloLectura(array $data, array $actual): void
    {
        $errors = [];
        foreach (['dis_id', 'dis_feing', 'dis_tipo'] as $campo) {
            if (!array_key_exists($campo, $data)) {
                continue;
            }
            $valorEnviado = trim((string)$data[$campo]);
            $valorActual = trim((string)($actual[$campo] ?? ''));
            if ($campo === 'dis_tipo') {
                $valorEnviado = strtoupper($valorEnviado);
                $valorActual = strtoupper($valorActual);
            }
            if ($valorEnviado !== $valorActual) {
                $errors[$campo] = ["El campo {$campo} no se puede modificar."];
            }
        }

        if ($errors) {
            throw new ValidationException($errors);
        }
    }

    private function normalizarId(string|int $id): string
    {
        $id = trim((string)$id);
        if ($id === '' || strlen($id) > 5 || !preg_match('/^[A-Za-z0-9_-]+$/', $id)) {
            throw new InvalidArgumentException('El ID del dispositivo no es válido.');
        }
        return $id;
    }

    private function longitud(string $valor): int
    {
        return function_exists('mb_strlen') ? mb_strlen($valor) : strlen($valor);
    }

    private function getRepository(): DispositivoRepository
    {
        if ($this->repository === null) {
            $this->repository = new DispositivoRepository();
        }

        return $this->repository;
    }
}
