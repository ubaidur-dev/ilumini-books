<?php

namespace App\Jobs;

use App\Models\ExportLog;
use App\Services\ExportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;
    public int $tries   = 1;

    public function __construct(public readonly ExportLog $exportLog) {}

    public function handle(ExportService $exportService): void
    {
        $exportService->run($this->exportLog, function (int $percent, string $step) {
            $this->exportLog->update(['progress' => $percent]);
        });
    }

    public function failed(\Throwable $e): void
    {
        $this->exportLog->update([
            'status'        => 'FAILED',
            'error_message' => $e->getMessage(),
        ]);
    }
}
