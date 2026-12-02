<?php

namespace App\Models;

class Incidencia
{
    public ?string $incid_id;
    public string $dis_id;
    public string $incid_titulo;
    public string $incid_desc;
    public ?string $incid_tipo;
    public ?string $incid_prioridad;
    public ?string $incid_stat;
    public ?string $incid_origen;
    public ?string $incid_feing;
    public ?string $incid_fesol;

    public function __construct(array $data = [])
    {
        $id = $data['incid_id'] ?? $data['id'] ?? null;
        $this->incid_id = $id !== null ? trim((string)$id) : null;
        $this->dis_id = trim((string)($data['dis_id'] ?? $data['dispositivo_id'] ?? ''));
        $this->incid_titulo = trim((string)($data['incid_titulo'] ?? $data['titulo'] ?? ''));
        $this->incid_desc = trim((string)($data['incid_desc'] ?? $data['descripcion'] ?? ''));
        $this->incid_tipo = $data['incid_tipo'] ?? $data['tipo'] ?? null;
        $this->incid_prioridad = $data['incid_prioridad'] ?? $data['prioridad'] ?? $data['gravedad'] ?? null;
        $this->incid_stat = $data['incid_stat'] ?? $data['estado'] ?? null;
        $this->incid_origen = $data['incid_origen'] ?? $data['origen'] ?? null;
        $this->incid_feing = $data['incid_feing'] ?? $data['fecha_reporte'] ?? null;
        $this->incid_fesol = $data['incid_fesol'] ?? $data['fecha_cierre'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'incid_id'        => $this->incid_id,
            'dis_id'          => $this->dis_id,
            'incid_titulo'    => $this->incid_titulo,
            'incid_desc'      => $this->incid_desc,
            'incid_tipo'      => $this->incid_tipo,
            'incid_prioridad' => $this->incid_prioridad,
            'incid_stat'      => $this->incid_stat,
            'incid_origen'    => $this->incid_origen,
            'incid_feing'     => $this->incid_feing,
            'incid_fesol'     => $this->incid_fesol,
        ];
    }
}
