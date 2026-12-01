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

    public function findAll(): array
    {
        $sql = "SELECT * FROM dispositivos ORDER BY id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function findAllRegistrados(): array
    {
        $sql = 'SELECT dis_id, dis_nombre, dis_tipo, dis_ip, dis_mac, dis_sisop, dis_obs,
                       dis_stat, dis_img, dis_ubi, dis_feing, dis_femod
                FROM dispositivos
                ORDER BY dis_feing DESC, dis_id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM dispositivos WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByIp(string $ip): ?array
    {
        $sql = "SELECT * FROM dispositivos WHERE ip = :ip LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['ip' => $ip]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO dispositivos (nombre, ip, mac, tipo, ubicacion, estado) 
                VALUES (:nombre, :ip, :mac, :tipo, :ubicacion, :estado)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nombre'    => $data['nombre'],
            'ip'        => $data['ip'],
            'mac'       => $data['mac'] ?? null,
            'tipo'      => $data['tipo'] ?? 'Otro',
            'ubicacion' => $data['ubicacion'] ?? null,
            'estado'    => $data['estado'] ?? 'desconocido'
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function createWithInitialMonitoring(array $data): array
    {
        $lockAcquired = false;

        try {
            $lock = $this->db->query("SELECT GET_LOCK('registrar_dispositivo_red', 5)")->fetchColumn();
            if ((int)$lock !== 1) {
                throw new RuntimeException('No fue posible reservar el registro de dispositivos.');
            }
            $lockAcquired = true;

            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                'SELECT dis_id FROM dispositivos WHERE dis_ip = :ip LIMIT 1 FOR UPDATE'
            );
            $stmt->execute(['ip' => $data['ip']]);
            if ($stmt->fetch()) {
                throw new ValidationException([
                    'ip' => "La dirección IP '{$data['ip']}' ya está registrada en otro dispositivo."
                ]);
            }

            $deviceId = $this->nextIdentifier('dispositivos', 'dis_id', 'D', 4);
            $monitorId = $this->nextIdentifier('monitoreo', 'mon_id', 'M', 7);

            $stmt = $this->db->prepare(
                'INSERT INTO dispositivos
                    (dis_id, dis_nombre, dis_tipo, dis_ip, dis_mac, dis_sisop, dis_obs, dis_stat, dis_img, dis_ubi, dis_feing)
                 VALUES
                    (:dis_id, :dis_nombre, :dis_tipo, :dis_ip, :dis_mac, :dis_sisop, :dis_obs, :dis_stat, :dis_img, :dis_ubi, NOW())'
            );
            $stmt->execute([
                'dis_id' => $deviceId,
                'dis_nombre' => $data['nombre'],
                'dis_tipo' => $data['tipo'],
                'dis_ip' => $data['ip'],
                'dis_mac' => $data['dis_mac'],
                'dis_sisop' => $data['dis_sisop'],
                'dis_obs' => $data['dis_obs'],
                'dis_stat' => '1',
                'dis_img' => $data['dis_img'],
                'dis_ubi' => $data['ubicacion'],
            ]);

            $stmt = $this->db->prepare(
                'INSERT INTO monitoreo (mon_id, dis_id, mon_conexion, mon_latencia, mon_fec)
                 VALUES (:mon_id, :dis_id, :mon_conexion, :mon_latencia, NOW())'
            );
            $stmt->execute([
                'mon_id' => $monitorId,
                'dis_id' => $deviceId,
                'mon_conexion' => '05',
                'mon_latencia' => 0.00,
            ]);

            $stmt = $this->db->prepare('SELECT * FROM dispositivos WHERE dis_id = :dis_id');
            $stmt->execute(['dis_id' => $deviceId]);
            $device = $stmt->fetch();
            if (!$device) {
                throw new RuntimeException('No fue posible recuperar el dispositivo registrado.');
            }

            $this->db->commit();
            return $device;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        } finally {
            if ($lockAcquired) {
                $this->db->query("SELECT RELEASE_LOCK('registrar_dispositivo_red')");
            }
        }
    }

    private function nextIdentifier(string $table, string $column, string $prefix, int $numberWidth): string
    {
        $sql = "SELECT MAX(CAST(SUBSTRING({$column}, 2) AS UNSIGNED))
                FROM {$table}
                WHERE {$column} REGEXP '^{$prefix}[0-9]+$'";
        $lastNumber = (int)$this->db->query($sql)->fetchColumn();
        $nextNumber = $lastNumber + 1;
        $identifier = $prefix . str_pad((string)$nextNumber, $numberWidth, '0', STR_PAD_LEFT);

        if (strlen($identifier) > $numberWidth + 1) {
            throw new RuntimeException("Se agotó el espacio disponible para generar IDs en {$table}.");
        }

        return $identifier;
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE dispositivos 
                SET nombre = :nombre, 
                    ip = :ip, 
                    mac = :mac, 
                    tipo = :tipo, 
                    ubicacion = :ubicacion,
                    estado = :estado 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'        => $id,
            'nombre'    => $data['nombre'],
            'ip'        => $data['ip'],
            'mac'       => $data['mac'] ?? null,
            'tipo'      => $data['tipo'] ?? 'Otro',
            'ubicacion' => $data['ubicacion'] ?? null,
            'estado'    => $data['estado'] ?? 'desconocido'
        ]);
    }

    public function updateEstado(int $id, string $estado, ?string $ultimoMonitoreo = null): bool
    {
        $ultimoMonitoreo = $ultimoMonitoreo ?? date('Y-m-d H:i:s');
        $sql = "UPDATE dispositivos 
                SET estado = :estado, ultimo_monitoreo = :ultimo_monitoreo 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'               => $id,
            'estado'           => $estado,
            'ultimo_monitoreo' => $ultimoMonitoreo
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM dispositivos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getMetricas(): array
    {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN estado = 'en_linea' THEN 1 ELSE 0 END) as en_linea,
                    SUM(CASE WHEN estado = 'fuera_de_linea' THEN 1 ELSE 0 END) as fuera_de_linea,
                    SUM(CASE WHEN estado = 'advertencia' THEN 1 ELSE 0 END) as advertencia,
                    SUM(CASE WHEN estado = 'desconocido' THEN 1 ELSE 0 END) as desconocido
                FROM dispositivos";
        $stmt = $this->db->query($sql);
        return $stmt->fetch() ?: [
            'total' => 0,
            'en_linea' => 0,
            'fuera_de_linea' => 0,
            'advertencia' => 0,
            'desconocido' => 0
        ];
    }
}
