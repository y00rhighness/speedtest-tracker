<?php

namespace App\Console\Commands;

use App\Actions\GetLibreSpeedSpeedtestServers;
use Illuminate\Console\Command;

use function Laravel\Prompts\table;

class LibreSpeedListServers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:librespeed-list-servers
                            {search? : Search for a server by name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get a list of available LibreSpeed speedtest servers.';

    protected $aliases = ['app:ookla-list-servers'];

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $servers = GetLibreSpeedSpeedtestServers::forApi();
        if ($servers === []) {
            $this->fail('Unable to retrieve LibreSpeed servers. Check the catalog and the application log.');
        }

        $search = (string) $this->argument('search');
        $rows = collect($servers)->filter(fn (array $server) => stripos($server['name'], $search) !== false);
        table(['ID', 'Host', 'Name', 'Location', 'Country'], $rows);
    }
}
