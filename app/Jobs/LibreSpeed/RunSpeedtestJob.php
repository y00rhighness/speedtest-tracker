<?php

namespace App\Jobs\LibreSpeed;

use App\Enums\ResultStatus;
use App\Events\SpeedtestFailed;
use App\Events\SpeedtestRunning;
use App\Helpers\LibreSpeed;
use App\Models\Result;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\SkipIfBatchCancelled;
use Illuminate\Support\Arr;
use JsonException;
use RuntimeException;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class RunSpeedtestJob implements ShouldQueue
{
    use Batchable, Queueable;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Result $result,
    ) {}

    /**
     * Get the middleware the job should pass through.
     *
     * @return array<int, object>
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
        $this->result->update([
            'status' => ResultStatus::Running,
        ]);

        SpeedtestRunning::dispatch($this->result);

        $serverId = $this->result->server_id;
        $command = ['librespeed-cli', '--json', '--no-icmp'];
        if ($path = config('speedtest.librespeed_local_json')) {
            $command[] = '--local-json='.$path;
        }
        if ($interface = config('speedtest.interface')) {
            $command[] = '--interface='.$interface;
        }
        if ($serverId !== null) {
            $command[] = '--server='.$serverId;
        } else {
            foreach (array_filter(array_map('trim', explode(',', (string) config('speedtest.blocked_servers'))), 'strlen') as $blocked) {
                $command[] = '--exclude='.$blocked;
            }
        }

        $process = new Process($command);
        $process->setTimeout(75);

        try {
            $process->mustRun();
            $output = LibreSpeed::parseReport($process->getOutput(), $serverId);
        } catch (RuntimeException|JsonException $exception) {
            $message = $exception instanceof ProcessFailedException
                ? trim($process->getErrorOutput()) ?: $exception->getMessage()
                : $exception->getMessage();
            $this->result->update([
                'data->type' => 'log',
                'data->level' => 'error',
                'data->message' => mb_substr($message, 0, 2000),
                'status' => ResultStatus::Failed,
            ]);

            $this->batch()->cancel();

            SpeedtestFailed::dispatch($this->result);

            return;
        }

        $this->result->update([
            'ping' => Arr::get($output, 'ping.latency'),
            'download' => Arr::get($output, 'download.bandwidth'),
            'upload' => Arr::get($output, 'upload.bandwidth'),
            'download_bytes' => Arr::get($output, 'download.bytes'),
            'upload_bytes' => Arr::get($output, 'upload.bytes'),
            'data' => $output,
        ]);
    }
}
