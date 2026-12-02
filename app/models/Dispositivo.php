<?php

namespace App\Models;

class Dispositivo
{
    public ?string $dis_id;
    public ?string $dis_nombre;
    public ?string $dis_tipo;
    public ?string $dis_ip;
    public ?string $dis_mac;
    public ?string $dis_sisop;
    public ?string $dis_obs;
    public ?string $dis_stat;
    public ?string $dis_img;
    public ?string $dis_ubi;
    public ?string $dis_feing;
    public ?string $dis_femod;

    public function __construct(array $data = [])
    {
        $this->dis_id = isset($data['dis_id']) ? trim((string)$data['dis_id']) : null;
        $this->dis_nombre = isset($data['dis_nombre']) ? trim((string)$data['dis_nombre']) : null;
        $this->dis_tipo = isset($data['dis_tipo']) ? trim((string)$data['dis_tipo']) : null;
        $this->dis_ip = isset($data['dis_ip']) ? trim((string)$data['dis_ip']) : null;
        $this->dis_mac = isset($data['dis_mac']) ? trim((string)$data['dis_mac']) : null;
        $this->dis_sisop = isset($data['dis_sisop']) ? trim((string)$data['dis_sisop']) : null;
        $this->dis_obs = isset($data['dis_obs']) ? trim((string)$data['dis_obs']) : null;
        $this->dis_stat = isset($data['dis_stat']) ? trim((string)$data['dis_stat']) : null;
        $this->dis_img = isset($data['dis_img']) ? trim((string)$data['dis_img']) : null;
        $this->dis_ubi = isset($data['dis_ubi']) ? trim((string)$data['dis_ubi']) : null;
        $this->dis_feing = $data['dis_feing'] ?? null;
        $this->dis_femod = $data['dis_femod'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'dis_id' => $this->dis_id,
            'dis_nombre' => $this->dis_nombre,
            'dis_tipo' => $this->dis_tipo,
            'dis_ip' => $this->dis_ip,
            'dis_mac' => $this->dis_mac,
            'dis_sisop' => $this->dis_sisop,
            'dis_obs' => $this->dis_obs,
            'dis_stat' => $this->dis_stat,
            'dis_img' => $this->dis_img,
            'dis_ubi' => $this->dis_ubi,
            'dis_feing' => $this->dis_feing,
            'dis_femod' => $this->dis_femod,
        ];
    }
}
