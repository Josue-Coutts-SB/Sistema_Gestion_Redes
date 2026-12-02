<?php

namespace App\Repositories;

use Config\Database;
use PDO;
use RuntimeException;

class MonitoreoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Registra un nuevo monitoreo asociado a un dispositivo.
     * Tabla `monitoreo`: mon_id (char 8), dis_id (char 5), mon_conexion, mon_latencia, mon_ucpu, mon_umem, mon_fec.
     */
    public function registrar(
        string|int $disId,
        string $conexion,
        ?float $latencia = null,
        ?float $ucpu = null,
        ?float $umem = null
    ): string {
        $monId = $this->generateNextId();

        $sql = "INSERT INTO monitoreo (mon_id, dis_id, mon_conexion, mon_latencia, mon_ucpu, mon_umem, mon_fec)
                VALUES (:mon_id, :dis_id, :mon_conexion, :mon_latencia, :mon_ucpu, :mon_umem, :mon_fec)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'mon_id'        => $monId,
            'dis_id'        => trim((string)$disId),
            'mon_conexion'  => $conexion,
            'mon_latencia'  => $latencia,
            'mon_ucpu'      => $ucpu,
            'mon_umem'      => $umem,
            'mon_fec'       => date('Y-m-d H:i:s'),
        ]);

        return $monId;
    }

    /**
     * Últimos monitoreos registrados, con datos del dispositivo asociado.
     */
    public function findUltimos(int $limit = 20): array
    {
        $sql = "SELECT m.mon_id, m.dis_id, m.mon_conexion, m.mon_latencia, m.mon_fec,
                       d.dis_nombre, d.dis_ip, d.dis_tipo
                FROM monitoreo m
                INNER JOIN dispositivos d ON d.dis_id = m.dis_id
                ORDER BY m.mon_fec DESC, m.mon_id DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Historial de monitoreo de un dispositivo concreto.
     */
    public function findPorDispositivo(string|int $disId, int $limit = 10): array
    {
        $sql = "SELECT mon_id, dis_id, mon_conexion, mon_latencia, mon_ucpu, mon_umem, mon_fec
                FROM monitoreo
                WHERE dis_id = :dis_id
                ORDER BY mon_fec DESC, mon_id DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':dis_id', trim((string)$disId));
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function generateNextId(): string
    {
        $stmt = $this->db->query('SELECT MAX(CAST(mon_id AS UNSIGNED)) FROM monitoreo');
        $next = (int)$stmt->fetchColumn() + 1;
        if ($next > 99999999) {
            throw new RuntimeException('No quedan IDs numéricos de monitoreo disponibles.');
        }

        return str_pad((string)$next, 8, '0', STR_PAD_LEFT);
    }
}
