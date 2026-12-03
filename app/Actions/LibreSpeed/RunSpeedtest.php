<?php

namespace App\Actions\LibreSpeed;

use App\Enums\ResultService;
use App\Enums\ResultStatus;
use App\Events\SpeedtestWaiting;
use App\Jobs\CheckForInternetConnectionJob;
use App\Jobs\LibreSpeed\BenchmarkSpeedtestJob;
use App\Jobs\LibreSpeed\CompleteSpeedtestJob;
use App\Jobs\LibreSpeed\RunSpeedtestJob;
use App\Jobs\LibreSpeed\SelectSpeedtestServerJob;
use App\Jobs\LibreSpeed\SkipSpeedtestJob;
use App\Jobs\LibreSpeed\StartSpeedtestJob;
use App\Models\Result;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Lorisleiva\Actions\Concerns\AsAction;
use Throwable;

class RunSpeedtest
{
    use AsAction;

    public function handle(bool $scheduled = false, ?int $serverId = null, ?int $dispatchedBy = null): mixed
    {
        $result = Result::create([
            'data->server->id' => $serverId,
            'service' => ResultService::LibreSpeed,
            'status' => ResultStatus::Waiting,
            'scheduled' => $scheduled,
            'dispatched_by' => $dispatchedBy,
        ]);

        SpeedtestWaiting::dispatch($result);

        Bus::batch([
            [
                new StartSpeedtestJob($result),
                new CheckForInternetConnectionJob($result),
                new SkipSpeedtestJob($result),
                new SelectSpeedtestServerJob($result),
                new RunSpeedtestJob($result),
                new BenchmarkSpeedtestJob($result),
                new CompleteSpeedtestJob($result),
            ],
        ])->catch(function (Batch $batch, ?Throwable $e) {
            Log::error(sprintf('Speedtest batch "%s" failed for an unknown reason.', $batch->id));
        })->name('LibreSpeed Speedtest')->dispatch();

        return $result;
    }
}
