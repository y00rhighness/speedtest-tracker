<?php

namespace App\Jobs\LibreSpeed;

use App\Models\Result;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\SkipIfBatchCancelled;
use Illuminate\Support\Arr;

class SelectSpeedtestServerJob implements ShouldQueue
{
    use Batchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Result $result,
    ) {}

    /**
     * Get the middleware the job should pass through.
     */
    public function middleware(): array
    {
        return [
            new SkipIfBatchCancelled,
        ];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // If the server id is already set, we don't need to do anything.
        if ($this->result->server_id !== null) {
            return;
        }

        // If preferred servers are set in the config, we can use that,
        // but only if the test is scheduled.
        if ($this->result->scheduled && ! blank(config('speedtest.servers'))) {
            $servers = array_values(array_filter(array_map('trim', explode(',', config('speedtest.servers'))), 'strlen'));
            if ($servers !== []) {
                $this->result->update(['data->server->id' => (int) Arr::random($servers)]);
            }
        }
    }
}
