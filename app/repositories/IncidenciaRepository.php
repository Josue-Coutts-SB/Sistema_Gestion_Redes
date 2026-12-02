<?php

namespace App\Repositories;

use Config\Database;
use PDO;

class IncidenciaRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    private const COLUMNS = 'i.incid_id, i.dis_id, i.incid_titulo, i.incid_desc, i.incid_tipo, i.incid_prioridad, i.incid_stat, i.incid_origen, i.incid_feing, i.incid_fesol';

    public function findAll(): array
    {
        $sql = 'SELECT ' . self::COLUMNS . ',
                       d.dis_nombre AS dispositivo_nombre,
                       d.dis_ip AS dispositivo_ip,
                       d.dis_tipo AS dispositivo_tipo
                FROM incidencias i
                LEFT JOIN dispositivos d ON d.dis_id = i.dis_id
                ORDER BY i.incid_feing DESC, i.incid_id DESC';
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function findById(string|int $id): ?array
    {
        $sql = 'SELECT ' . self::COLUMNS . ',
                       d.dis_nombre AS dispositivo_nombre,
                       d.dis_ip AS dispositivo_ip,
                       d.dis_tipo AS dispositivo_tipo
                FROM incidencias i
                LEFT JOIN dispositivos d ON d.dis_id = i.dis_id
                WHERE i.incid_id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => (string)$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findPorDispositivo(string|int $dispositivoId): array
    {
        $sql = 'SELECT ' . self::COLUMNS . '
                FROM incidencias i
                WHERE i.dis_id = :dis_id
                ORDER BY i.incid_feing DESC, i.incid_id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['dis_id' => (string)$dispositivoId]);
        return $stmt->fetchAll();
    }

    /**
     * Verifica si el dispositivo ya tiene una incidencia en proceso ('P').
     */
    public function existeEnProcesoPorDispositivo(string|int $dispositivoId): bool
    {
        $sql = "SELECT 1
                FROM incidencias
                WHERE dis_id = :dis_id AND UPPER(incid_stat) = 'P'
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['dis_id' => trim((string)$dispositivoId)]);
        return (bool)$stmt->fetchColumn();
    }

    public function create(array $data): string
    {
        $id = isset($data['incid_id']) && trim((string)$data['incid_id']) !== ''
            ? substr(trim((string)$data['incid_id']), 0, 10)
            : $this->generateNextId();

        $sql = "INSERT INTO incidencias (
                    incid_id, dis_id, incid_titulo, incid_desc, incid_tipo,
                    incid_prioridad, incid_stat, incid_origen, incid_feing
                ) VALUES (
                    :incid_id, :dis_id, :incid_titulo, :incid_desc, :incid_tipo,
                    :incid_prioridad, :incid_stat, :incid_origen, :incid_feing
                )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'incid_id'        => $id,
            'dis_id'          => (string)($data['dis_id'] ?? $data['dispositivo_id'] ?? ''),
            'incid_titulo'    => $data['incid_titulo'] ?? $data['titulo'] ?? null,
            'incid_desc'      => $data['incid_desc'] ?? $data['descripcion'] ?? null,
            'incid_tipo'      => $this->normalizeChar($data['incid_tipo'] ?? $data['tipo'] ?? $data['categoria'] ?? null, 2),
            'incid_prioridad' => $this->normalizeChar($data['incid_prioridad'] ?? $data['prioridad'] ?? $data['gravedad'] ?? 'MD', 2),
            'incid_stat'      => $this->normalizeChar($data['incid_stat'] ?? $data['estado'] ?? '1', 1),
            'incid_origen'    => $this->normalizeChar($data['incid_origen'] ?? $data['origen'] ?? 'M', 1),
            'incid_feing'     => $data['incid_feing'] ?? date('Y-m-d H:i:s'),
        ]);

        return $id;
    }

    public function update(string|int $id, array $data): bool
    {
        $sql = "UPDATE incidencias
                SET dis_id          = COALESCE(:dis_id, dis_id),
                    incid_titulo    = :incid_titulo,
                    incid_desc      = :incid_desc,
                    incid_tipo      = :incid_tipo,
                    incid_prioridad = :incid_prioridad,
                    incid_stat      = :incid_stat,
                    incid_origen    = :incid_origen,
                    incid_fesol     = :incid_fesol
                WHERE incid_id = :incid_id";
        $stmt = $this->db->prepare($sql);
        $disId = isset($data['dis_id']) && trim((string)$data['dis_id']) !== ''
            ? trim((string)$data['dis_id'])
            : null;
        return $stmt->execute([
            'incid_id'        => (string)$id,
            'dis_id'          => $disId,
            'incid_titulo'    => $data['incid_titulo'] ?? $data['titulo'] ?? null,
            'incid_desc'      => $data['incid_desc'] ?? $data['descripcion'] ?? null,
            'incid_tipo'      => $this->normalizeChar($data['incid_tipo'] ?? $data['tipo'] ?? $data['categoria'] ?? null, 2),
            'incid_prioridad' => $this->normalizeChar($data['incid_prioridad'] ?? $data['prioridad'] ?? $data['gravedad'] ?? null, 2),
            'incid_stat'      => $this->normalizeChar($data['incid_stat'] ?? $data['estado'] ?? null, 1),
            'incid_origen'    => $this->normalizeChar($data['incid_origen'] ?? $data['origen'] ?? null, 1),
            'incid_fesol'     => $data['incid_fesol'] ?? $data['fecha_cierre'] ?? null,
        ]);
    }

    public function cambiarEstado(string|int $id, string $estado): bool
    {
        $codigo = $this->normalizeChar($estado, 1);
        $esResuelta = in_array(strtoupper((string)$codigo), ['3', 'R', 'S'], true)
            || in_array(strtolower(trim($estado)), ['resuelta', 'solucionada'], true);
        $fechaSolucion = $esResuelta ? date('Y-m-d H:i:s') : null;

        $sql = "UPDATE incidencias
                SET incid_stat = :incid_stat, incid_fesol = :incid_fesol
                WHERE incid_id = :incid_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'incid_id'    => (string)$id,
            'incid_stat'  => $codigo,
            'incid_fesol' => $fechaSolucion,
        ]);
    }

    public function delete(string|int $id): bool
    {
        $sql = "DELETE FROM incidencias WHERE incid_id = :incid_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['incid_id' => trim((string)$id)]);
        return $stmt->rowCount() > 0;
    }

    public function getMetricas(): array
    {
        $totalStmt = $this->db->query("SELECT COUNT(*) as total FROM incidencias");
        $total = (int)$totalStmt->fetchColumn();

        $groupStmt = $this->db->query("SELECT incid_stat, COUNT(*) as cantidad FROM incidencias GROUP BY incid_stat");
        $porEstado = [];
        foreach ($groupStmt->fetchAll() as $row) {
            $clave = $row['incid_stat'] ?? 'sin_estado';
            $porEstado[(string)$clave] = (int)$row['cantidad'];
        }

        return [
            'total'      => $total,
            'por_estado' => $porEstado,
        ];
    }

    public function generateNextId(): string
    {
        $stmt = $this->db->query("SELECT MAX(CAST(incid_id AS UNSIGNED)) FROM incidencias");
        $max = (int)$stmt->fetchColumn();
        return str_pad((string)($max + 1), 10, '0', STR_PAD_LEFT);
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
