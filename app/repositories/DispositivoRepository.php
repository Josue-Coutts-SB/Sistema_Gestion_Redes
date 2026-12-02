<?php

namespace App\Repositories;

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
        $sql = 'SELECT ' . self::COLUMNS . ' FROM dispositivos WHERE dis_id = :dis_id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['dis_id' => trim((string)$id)]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByIp(string $ip): ?array
    {
        $sql = 'SELECT ' . self::COLUMNS . ' FROM dispositivos WHERE dis_ip = :dis_ip LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['dis_ip' => $ip]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): string
    {
        $id = trim((string)($data['dis_id'] ?? ''));
        if ($id === '') {
            $id = $this->generateNextId();
        }

        $sql = "INSERT INTO dispositivos (
                    dis_id, dis_nombre, dis_tipo, dis_ip, dis_mac, dis_sisop,
                    dis_obs, dis_stat, dis_img, dis_ubi, dis_feing, dis_femod
                ) VALUES (
                    :dis_id, :dis_nombre, :dis_tipo, :dis_ip, :dis_mac, :dis_sisop,
                    :dis_obs, :dis_stat, :dis_img, :dis_ubi, :dis_feing, NULL
                )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'dis_id' => $id,
            'dis_nombre' => $data['dis_nombre'],
            'dis_tipo' => $data['dis_tipo'],
            'dis_ip' => $data['dis_ip'],
            'dis_mac' => $data['dis_mac'],
            'dis_sisop' => $data['dis_sisop'],
            'dis_obs' => $data['dis_obs'],
            'dis_stat' => $data['dis_stat'] ?: '2',
            'dis_img' => $data['dis_img'],
            'dis_ubi' => $data['dis_ubi'],
            'dis_feing' => date('Y-m-d H:i:s'),
        ]);

        return $id;
    }

    public function update(string|int $id, array $data): bool
    {
        $sql = "UPDATE dispositivos
                SET dis_nombre = :dis_nombre,
                    dis_ip = :dis_ip,
                    dis_mac = :dis_mac,
                    dis_sisop = :dis_sisop,
                    dis_obs = :dis_obs,
                    dis_stat = :dis_stat,
                    dis_img = :dis_img,
                    dis_ubi = :dis_ubi,
                    dis_femod = :dis_femod
                WHERE dis_id = :dis_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'dis_id' => trim((string)$id),
            'dis_nombre' => $data['dis_nombre'],
            'dis_ip' => $data['dis_ip'],
            'dis_mac' => $data['dis_mac'],
            'dis_sisop' => $data['dis_sisop'],
            'dis_obs' => $data['dis_obs'],
            'dis_stat' => $data['dis_stat'],
            'dis_img' => $data['dis_img'],
            'dis_ubi' => $data['dis_ubi'],
            'dis_femod' => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateEstado(string|int $id, string $estado, ?string $ultimoMonitoreo = null): bool
    {
        $estados = [
            'conectado' => '1',
            'en_linea' => '1',
            'online' => '1',
            'desconectado' => '0',
            'fuera_de_linea' => '0',
            'offline' => '0',
            'advertencia' => '2',
            'desconocido' => '2',
        ];
        $estado = strtolower(trim($estado));
        $estado = in_array($estado, ['0', '1', '2'], true)
            ? $estado
            : ($estados[$estado] ?? '2');

        $sql = "UPDATE dispositivos
                SET dis_stat = :dis_stat, dis_femod = :dis_femod
                WHERE dis_id = :dis_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'dis_id' => trim((string)$id),
            'dis_stat' => $estado,
            'dis_femod' => $ultimoMonitoreo ?? date('Y-m-d H:i:s'),
        ]);
    }

    public function delete(string|int $id): bool
    {
        $sql = "DELETE FROM dispositivos WHERE dis_id = :dis_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['dis_id' => trim((string)$id)]);
        return $stmt->rowCount() > 0;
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
        $stmt = $this->db->query(
            'SELECT MAX(CAST(dis_id AS UNSIGNED)) FROM dispositivos'
        );
        $next = (int)$stmt->fetchColumn() + 1;
        if ($next > 99999) {
            throw new RuntimeException('No quedan IDs numéricos de cinco caracteres disponibles.');
        }

        return str_pad((string)$next, 5, '0', STR_PAD_LEFT);
    }
}
