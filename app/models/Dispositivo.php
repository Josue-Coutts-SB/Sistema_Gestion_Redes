<?php

namespace App\Models;

class Dispositivo
{
    public ?int $id;
    public string $nombre;
    public string $ip;
    public ?string $mac;
    public ?string $sistema_operativo;
    public string $tipo;
    public string $estado;
    public ?string $ubicacion;
    public ?string $imagen;
    public ?string $created_at;
    public ?string $updated_at;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int)$data['id'] : null;
        $this->nombre = trim($data['nombre'] ?? '');
        $this->ip = trim($data['ip'] ?? '');
        $this->mac = !empty($data['mac']) ? trim($data['mac']) : null;
        $this->tipo = $data['tipo'] ?? 'Otro';
        $this->ubicacion = !empty($data['ubicacion']) ? trim($data['ubicacion']) : null;
        $this->estado = $data['estado'] ?? 'desconocido';
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'ip' => $this->ip,
            'mac' => $this->mac,
            'tipo' => $this->tipo,
            'ubicacion' => $this->ubicacion,
            'estado' => $this->estado,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
