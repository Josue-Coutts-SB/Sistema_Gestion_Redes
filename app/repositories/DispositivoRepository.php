<?php

namespace App\Repositories;

use App\Exceptions\ValidationException;
use Config\Database;
use PDO;
use RuntimeException;

class DispositivoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    private const COLUMNS = 'dis_id, dis_nombre, dis_tipo, dis_ip, dis_mac, dis_sisop, dis_obs, dis_stat, dis_img, dis_ubi, dis_feing, dis_femod';

    public function findAll(): array
    {
        $sql = 'SELECT ' . self::COLUMNS . ' FROM dispositivos ORDER BY dis_id DESC';
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function findById(string|int $id): ?array
    {
        $sql = 'SELECT ' . self::COLUMNS . ' FROM dispositivos WHERE dis_id = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => (string)$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByIp(string $ip): ?array
    {
        $sql = 'SELECT ' . self::COLUMNS . ' FROM dispositivos WHERE dis_ip = :ip LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['ip' => $ip]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): string
    {
        $id = isset($data['dis_id']) && trim((string)$data['dis_id']) !== ''
            ? substr(trim((string)$data['dis_id']), 0, 5)
            : $this->generateNextId();

        $sql = "INSERT INTO dispositivos (
                    dis_id, dis_nombre, dis_tipo, dis_ip, dis_mac,
                    dis_sisop, dis_obs, dis_stat, dis_img, dis_ubi, dis_feing
                ) VALUES (
                    :dis_id, :dis_nombre, :dis_tipo, :dis_ip, :dis_mac,
                    :dis_sisop, :dis_obs, :dis_stat, :dis_img, :dis_ubi, :dis_feing
                )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'dis_id'     => $id,
            'dis_nombre' => $data['dis_nombre'] ?? $data['nombre'] ?? null,
            'dis_tipo'   => $this->normalizeChar($data['dis_tipo'] ?? $data['tipo'] ?? null, 2),
            'dis_ip'     => $data['dis_ip'] ?? $data['ip'] ?? null,
            'dis_mac'    => $data['dis_mac'] ?? $data['mac'] ?? null,
            'dis_sisop'  => $data['dis_sisop'] ?? $data['sistema_operativo'] ?? null,
            'dis_obs'    => $data['dis_obs'] ?? $data['observaciones'] ?? $data['descripcion'] ?? $data['obs'] ?? null,
            'dis_stat'   => $this->normalizeChar($data['dis_stat'] ?? $data['estado'] ?? '1', 1),
            'dis_img'    => (string)($data['dis_img'] ?? $data['imagen'] ?? ''),
            'dis_ubi'    => (string)($data['dis_ubi'] ?? $data['ubicacion'] ?? ''),
            'dis_feing'  => $data['dis_feing'] ?? date('Y-m-d H:i:s'),
        ]);

        return $id;
    }

    public function update(string|int $id, array $data): bool
    {
        $sql = "UPDATE dispositivos 
                SET dis_nombre = :dis_nombre,
                    dis_tipo   = :dis_tipo,
                    dis_ip     = :dis_ip,
                    dis_mac    = :dis_mac,
                    dis_sisop  = :dis_sisop,
                    dis_obs    = :dis_obs,
                    dis_stat   = :dis_stat,
                    dis_img    = :dis_img,
                    dis_ubi    = :dis_ubi,
                    dis_femod  = :dis_femod
                WHERE dis_id = :dis_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'dis_id'     => (string)$id,
            'dis_nombre' => $data['dis_nombre'] ?? $data['nombre'] ?? null,
            'dis_tipo'   => $this->normalizeChar($data['dis_tipo'] ?? $data['tipo'] ?? null, 2),
            'dis_ip'     => $data['dis_ip'] ?? $data['ip'] ?? null,
            'dis_mac'    => $data['dis_mac'] ?? $data['mac'] ?? null,
            'dis_sisop'  => $data['dis_sisop'] ?? $data['sistema_operativo'] ?? null,
            'dis_obs'    => $data['dis_obs'] ?? $data['observaciones'] ?? $data['descripcion'] ?? $data['obs'] ?? null,
            'dis_stat'   => $this->normalizeChar($data['dis_stat'] ?? $data['estado'] ?? null, 1),
            'dis_img'    => (string)($data['dis_img'] ?? $data['imagen'] ?? ''),
            'dis_ubi'    => (string)($data['dis_ubi'] ?? $data['ubicacion'] ?? ''),
            'dis_femod'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateEstado(string|int $id, string $estado, ?string $ultimoMonitoreo = null): bool
    {
        $fechaMod = $ultimoMonitoreo ?? date('Y-m-d H:i:s');
        $sql = "UPDATE dispositivos 
                SET dis_stat = :dis_stat, dis_femod = :dis_femod 
                WHERE dis_id = :dis_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'dis_id'    => (string)$id,
            'dis_stat'  => $this->normalizeChar($estado, 1),
            'dis_femod' => $fechaMod,
        ]);
    }

    public function delete(string|int $id): bool
    {
        $sql = "DELETE FROM dispositivos WHERE dis_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => (string)$id]);
    }

    public function getMetricas(): array
    {
        $totalStmt = $this->db->query("SELECT COUNT(*) as total FROM dispositivos");
        $total = (int)$totalStmt->fetchColumn();

        $groupStmt = $this->db->query("SELECT dis_stat, COUNT(*) as cantidad FROM dispositivos GROUP BY dis_stat");
        $porEstado = [];
        foreach ($groupStmt->fetchAll() as $row) {
            $clave = $row['dis_stat'] ?? 'sin_estado';
            $porEstado[(string)$clave] = (int)$row['cantidad'];
        }

        return [
            'total'      => $total,
            'por_estado' => $porEstado,
        ];
    }

    private function generateNextId(): string
    {
        $stmt = $this->db->query("SELECT MAX(CAST(dis_id AS UNSIGNED)) FROM dispositivos");
        $max = (int)$stmt->fetchColumn();
        return str_pad((string)($max + 1), 5, '0', STR_PAD_LEFT);
    }

    private function normalizeChar(mixed $value, int $length): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string)$value);
        return $trimmed === '' ? null : substr($trimmed, 0, $length);
    }
}
