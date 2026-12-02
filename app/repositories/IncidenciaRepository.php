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

    public function findAll(): array
    {
        $sql = "SELECT i.*, d.nombre as dispositivo_nombre, d.ip as dispositivo_ip, d.tipo as dispositivo_tipo 
                FROM incidencias i 
                INNER JOIN dispositivos d ON d.id = i.dispositivo_id 
                ORDER BY i.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT i.*, d.nombre as dispositivo_nombre, d.ip as dispositivo_ip 
                FROM incidencias i 
                INNER JOIN dispositivos d ON d.id = i.dispositivo_id 
                WHERE i.id = :id 
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findPorDispositivo(int $dispositivoId): array
    {
        $sql = "SELECT * FROM incidencias 
                WHERE dispositivo_id = :dispositivo_id 
                ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['dispositivo_id' => $dispositivoId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO incidencias (dispositivo_id, titulo, descripcion, gravedad, estado) 
                VALUES (:dispositivo_id, :titulo, :descripcion, :gravedad, :estado)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'dispositivo_id' => $data['dispositivo_id'],
            'titulo'         => $data['titulo'],
            'descripcion'    => $data['descripcion'],
            'gravedad'       => $data['gravedad'] ?? 'media',
            'estado'         => $data['estado'] ?? 'abierta'
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
<<<<<<< Updated upstream
        $sql = "UPDATE incidencias 
                SET titulo = :titulo, 
                    descripcion = :descripcion, 
                    gravedad = :gravedad, 
                    estado = :estado,
                    fecha_cierre = :fecha_cierre 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'           => $id,
            'titulo'       => $data['titulo'],
            'descripcion'  => $data['descripcion'],
            'gravedad'     => $data['gravedad'],
            'estado'       => $data['estado'],
            'fecha_cierre' => $data['fecha_cierre'] ?? null
=======
        $sql = "UPDATE incidencias
                SET dis_id          = :dis_id,
                    incid_titulo    = :incid_titulo,
                    incid_desc      = :incid_desc,
                    incid_tipo      = :incid_tipo,
                    incid_prioridad = :incid_prioridad,
                    incid_stat      = :incid_stat,
                    incid_origen    = :incid_origen,
                    incid_feing     = :incid_feing,
                    incid_fesol     = :incid_fesol
                WHERE incid_id = :incid_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'incid_id'        => (string)$id,
            'dis_id'          => (string)($data['dis_id'] ?? $data['dispositivo_id'] ?? ''),
            'incid_titulo'    => $data['incid_titulo'] ?? $data['titulo'] ?? null,
            'incid_desc'      => $data['incid_desc'] ?? $data['descripcion'] ?? null,
            'incid_tipo'      => $this->normalizeChar($data['incid_tipo'] ?? $data['tipo'] ?? $data['categoria'] ?? null, 2),
            'incid_prioridad' => $this->normalizeChar($data['incid_prioridad'] ?? $data['prioridad'] ?? $data['gravedad'] ?? null, 2),
            'incid_stat'      => $this->normalizeChar($data['incid_stat'] ?? $data['estado'] ?? null, 1),
            'incid_origen'    => $this->normalizeChar($data['incid_origen'] ?? $data['origen'] ?? null, 1),
            'incid_feing'     => $data['incid_feing'] ?? null,
            'incid_fesol'     => $data['incid_fesol'] ?? $data['fecha_cierre'] ?? null,
>>>>>>> Stashed changes
        ]);
    }

    public function cambiarEstado(int $id, string $estado): bool
    {
        $fechaCierre = ($estado === 'resuelta') ? date('Y-m-d H:i:s') : null;
        $sql = "UPDATE incidencias 
                SET estado = :estado, fecha_cierre = :fecha_cierre 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'           => $id,
            'estado'       => $estado,
            'fecha_cierre' => $fechaCierre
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
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN estado = 'abierta' THEN 1 ELSE 0 END) as abiertas,
                    SUM(CASE WHEN estado = 'en_proceso' THEN 1 ELSE 0 END) as en_proceso,
                    SUM(CASE WHEN estado = 'resuelta' THEN 1 ELSE 0 END) as resueltas
                FROM incidencias";
        $stmt = $this->db->query($sql);
        return $stmt->fetch() ?: [
            'total' => 0,
            'abiertas' => 0,
            'en_proceso' => 0,
            'resueltas' => 0
        ];
    }
<<<<<<< Updated upstream
=======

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
>>>>>>> Stashed changes
}
