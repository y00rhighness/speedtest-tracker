<?php

namespace App\Actions;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Lorisleiva\Actions\Concerns\AsAction;
use RuntimeException;
use Throwable;

class GetLibreSpeedSpeedtestServers
{
    use AsAction;

    public function handle(): array
    {
        return collect(self::fetch())->mapWithKeys(fn (array $server) => [
            $server['id'] => $server['name'].' ('.$server['id'].')',
        ])->all();
    }

    public static function fetch(): array
    {
        try {
            $path = config('speedtest.librespeed_local_json');
            $json = $path ? file_get_contents($path) : Http::timeout(10)->retry(3, 250)
                ->get('https://librespeed.org/backend-servers/servers.php')->throw()->body();
            $servers = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
            if (! is_array($servers) || ! array_is_list($servers)) {
                throw new RuntimeException('Expected a LibreSpeed server list.');
            }

            return array_values(array_filter($servers, fn ($server) => isset($server['id'], $server['name'], $server['server'])));
        } catch (Throwable $exception) {
            Log::error('Unable to retrieve LibreSpeed servers.', ['error' => $exception->getMessage()]);

            return [];
        }
    }

    public static function forApi(): array
    {
        return array_map(fn (array $server) => [
            'id' => (string) $server['id'],
            'host' => parse_url($server['server'], PHP_URL_HOST) ?? 'Unknown',
            'name' => $server['name'],
            'location' => $server['location'] ?? 'Unknown',
            'country' => $server['country'] ?? 'Unknown',
        ], self::fetch());
    }
}
