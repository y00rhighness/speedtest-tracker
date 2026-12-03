<?php

namespace App\Helpers;

use UnexpectedValueException;

class LibreSpeed
{
    public static function parseReport(string $json, ?int $serverId): array
    {
        $reports = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        $report = $reports[0] ?? null;

        if (! is_array($report) || count($reports) !== 1 || empty($report['server']['name'])) {
            throw new UnexpectedValueException('Expected one LibreSpeed result with a server name.');
        }

        foreach (['ping', 'jitter', 'download', 'upload', 'bytes_received', 'bytes_sent'] as $metric) {
            if (! is_numeric($report[$metric] ?? null) || $report[$metric] < 0) {
                throw new UnexpectedValueException('Missing or invalid LibreSpeed metric: '.$metric);
            }
        }

        return [
            'type' => 'result',
            'timestamp' => $report['timestamp'] ?? null,
            'ping' => ['latency' => $report['ping'], 'jitter' => $report['jitter']],
            'download' => ['bandwidth' => (int) round($report['download'] * 125000), 'bytes' => $report['bytes_received']],
            'upload' => ['bandwidth' => (int) round($report['upload'] * 125000), 'bytes' => $report['bytes_sent']],
            'server' => [
                'id' => $serverId,
                'name' => $report['server']['name'],
                'host' => parse_url($report['server']['url'] ?? '', PHP_URL_HOST),
            ],
            'interface' => ['externalIp' => $report['client']['ip'] ?? null],
            'isp' => $report['client']['org'] ?? null,
        ];
    }
}
