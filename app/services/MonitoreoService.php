<?php

namespace App\Services;

use App\Repositories\DispositivoRepository;
use App\Repositories\MonitoreoRepository;
use InvalidArgumentException;

class MonitoreoService
{
    private DispositivoRepository $dispositivoRepo;
    private MonitoreoRepository $monitoreoRepo;

    public function __construct(
        ?DispositivoRepository $dispositivoRepo = null,
        ?MonitoreoRepository $monitoreoRepo = null
    ) {
        $this->dispositivoRepo = $dispositivoRepo ?? new DispositivoRepository();
        $this->monitoreoRepo = $monitoreoRepo ?? new MonitoreoRepository();
    }

    /**
     * HU3: Monitoreo en tiempo real de un dispositivo individual.
     * Valida el ID y la IP (sin espacios en blanco) antes de comprobar la conexión.
     */
    public function pingDispositivo(string|int $id): array
    {
        $disId = trim((string)$id);
        if ($disId === '') {
            throw new InvalidArgumentException('El ID del dispositivo es obligatorio para monitorear.');
        }

        $dispositivo = $this->dispositivoRepo->findById($disId);
        if (!$dispositivo) {
            throw new InvalidArgumentException("Dispositivo con ID {$disId} no encontrado para monitoreo.");
        }

        $ip = trim((string)($dispositivo['dis_ip'] ?? ''));
        if ($ip === '') {
            throw new InvalidArgumentException("El dispositivo {$disId} no tiene una dirección IP registrada para monitorear.");
        }
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            throw new InvalidArgumentException("La dirección IP '{$ip}' del dispositivo {$disId} no es válida para monitorear.");
        }

        $resultado = $this->verificarConectividad($ip);
        $codigo = $this->codigoCalidad($resultado['estado'], $resultado['latencia_ms']);

        // Actualizar el estado de conexión del dispositivo (dis_stat)
        $this->dispositivoRepo->updateEstado($disId, $resultado['estado']);

        // Registrar el monitoreo (código de conexión + latencia + fecha)
        $this->monitoreoRepo->registrar(
            $disId,
            $codigo,
            $resultado['latencia_ms']
        );

        return [
            'dis_id'      => $disId,
            'dis_nombre'  => $dispositivo['dis_nombre'] ?? null,
            'dis_ip'      => $ip,
            'dis_stat'    => $this->codigoEstado($resultado['estado']),
            'estado'      => $resultado['estado'],
            'codigo'      => $codigo,
            'latencia_ms' => $resultado['latencia_ms'],
            'detalles'    => $resultado['detalles'],
            'fecha'       => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * HU3: Monitoreo en tiempo real de toda la red.
     */
    public function monitorearTodos(): array
    {
        $dispositivos = $this->dispositivoRepo->findAll();
        $resultados = [];
        $errores = [];

        foreach ($dispositivos as $disp) {
            $disId = trim((string)($disp['dis_id'] ?? ''));
            try {
                $resultados[] = $this->pingDispositivo($disId);
            } catch (InvalidArgumentException $e) {
                $errores[] = [
                    'dis_id'  => $disId,
                    'mensaje' => $e->getMessage(),
                ];
            }
        }

        return [
            'total_verificados' => count($resultados),
            'dispositivos'      => $resultados,
            'errores'           => $errores,
            'metricas'          => $this->dispositivoRepo->getMetricas(),
        ];
    }

    public function obtenerUltimosMonitoreos(int $limit = 20): array
    {
        return $this->monitoreoRepo->findUltimos($limit);
    }

    public function obtenerHistorialDispositivo(string|int $dispositivoId, int $limit = 10): array
    {
        return $this->monitoreoRepo->findPorDispositivo($dispositivoId, $limit);
    }

    /**
     * Clasifica la conexión según los umbrales de latencia (códigos 01 a 05).
     *   01 Excelente | 02 Buena | 03 Aceptable | 04 Lenta | 05 Sin conexión
     */
    private function codigoCalidad(string $estado, ?float $latenciaMs): string
    {
        if ($estado === 'fuera_de_linea' || $latenciaMs === null) {
            return '05';
        }
        if ($latenciaMs < 50) {
            return '01';
        }
        if ($latenciaMs < 150) {
            return '02';
        }
        if ($latenciaMs <= 300) {
            return '03';
        }

        return '04';
    }

    /**
     * Traduce la clave de conexión al código almacenado en `dispositivos.dis_stat` (char 1).
     */
    private function codigoEstado(string $estado): string
    {
        return match (strtolower(trim($estado))) {
            'en_linea'    => '1',
            'advertencia' => '2',
            default       => '0',
        };
    }

    /**
     * Ejecuta una comprobación de red hacia la IP (Socket o ICMP adaptativo para Windows/Linux).
     */
    private function verificarConectividad(string $ip): array
    {
        $startTime = microtime(true);
        $estado = 'fuera_de_linea';
        $latenciaMs = null;
        $detalles = '';

        // Intento 1: Socket rápido en puertos comunes (80, 443, 22, 445, 8080) o ICMP
        $puertos = [80, 443, 22, 445, 8080, 53];
        $socketAbierto = false;

        foreach ($puertos as $puerto) {
            $fp = @fsockopen($ip, $puerto, $errno, $errstr, 0.4);
            if ($fp) {
                fclose($fp);
                $socketAbierto = true;
                $latenciaMs = (int)round((microtime(true) - $startTime) * 1000);
                $estado = ($latenciaMs > 300) ? 'advertencia' : 'en_linea';
                $detalles = "Conexión exitosa por puerto {$puerto}. Latencia: {$latenciaMs}ms";
                break;
            }
        }

        // Intento 2: Si los puertos están cerrados o filtrados, ejecutar comando ping ICMP del sistema
        if (!$socketAbierto) {
            $isWindows = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN');
            $cmd = $isWindows
                ? "ping -n 1 -w 800 " . escapeshellarg($ip)
                : "ping -c 1 -W 1 " . escapeshellarg($ip);

            $output = [];
            $returnVar = 0;
            @exec($cmd, $output, $returnVar);

            $latenciaMs = (int)round((microtime(true) - $startTime) * 1000);

            if ($returnVar === 0) {
                $estado = ($latenciaMs > 300) ? 'advertencia' : 'en_linea';
                $detalles = "Respuesta a ICMP Echo (Ping). Latencia: {$latenciaMs}ms";
            } else {
                $estado = 'fuera_de_linea';
                $latenciaMs = null;
                $detalles = "Sin respuesta a ICMP/Sockets. Equipo inalcanzable o bloqueado por firewall.";
            }
        }

        return [
            'estado'      => $estado,
            'latencia_ms' => $latenciaMs,
            'detalles'    => $detalles,
        ];
    }
}
