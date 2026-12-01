<?php

namespace App\Models;

class Dispositivo
{
    public ?string $dis_id;
    public string $dis_nombre;
    public ?string $dis_tipo;
    public string $dis_ip;
    public ?string $dis_mac;
    public ?string $dis_sisop;
    public ?string $dis_obs;
    public ?string $dis_stat;
    public string $dis_img;
    public string $dis_ubi;
    public ?string $dis_feing;
    public ?string $dis_femod;

    public function __construct(array $data = [])
    {
        $id = $data['dis_id'] ?? $data['id'] ?? null;
        $this->dis_id = $id !== null ? trim((string)$id) : null;
        $this->dis_nombre = trim((string)($data['dis_nombre'] ?? $data['nombre'] ?? ''));
        $this->dis_tipo = isset($data['dis_tipo']) ? trim((string)$data['dis_tipo']) : ($data['tipo'] ?? null);
        $this->dis_ip = trim((string)($data['dis_ip'] ?? $data['ip'] ?? ''));
        $mac = $data['dis_mac'] ?? $data['mac'] ?? null;
        $this->dis_mac = !empty($mac) ? trim((string)$mac) : null;
        $this->dis_sisop = $data['dis_sisop'] ?? $data['sistema_operativo'] ?? null;
        $this->dis_obs = $data['dis_obs'] ?? $data['observaciones'] ?? null;
        $this->dis_stat = $data['dis_stat'] ?? $data['estado'] ?? null;
        $this->dis_img = (string)($data['dis_img'] ?? $data['imagen'] ?? '');
        $this->dis_ubi = trim((string)($data['dis_ubi'] ?? $data['ubicacion'] ?? ''));
        $this->dis_feing = $data['dis_feing'] ?? $data['created_at'] ?? null;
        $this->dis_femod = $data['dis_femod'] ?? $data['updated_at'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'dis_id'     => $this->dis_id,
            'dis_nombre' => $this->dis_nombre,
            'dis_tipo'   => $this->dis_tipo,
            'dis_ip'     => $this->dis_ip,
            'dis_mac'    => $this->dis_mac,
            'dis_sisop'  => $this->dis_sisop,
            'dis_obs'    => $this->dis_obs,
            'dis_stat'   => $this->dis_stat,
            'dis_img'    => $this->dis_img,
            'dis_ubi'    => $this->dis_ubi,
            'dis_feing'  => $this->dis_feing,
            'dis_femod'  => $this->dis_femod,
        ];
    }
}
