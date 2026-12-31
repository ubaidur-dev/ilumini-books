<?php

namespace App\Jobs;

use App\Models\ImportLog;
use App\Services\ImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupImportProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;
    public int $tries   = 1;

    public function __construct(protected ImportLog $importLog) {}

    public function handle(ImportService $importService): void
    {
        $importLog = $this->importLog;
        $tempPath  = storage_path('app/private/' . $importLog->temp_file_path);

        $importSummary = ['tables' => [], 'media_stats' => [], 'errors' => []];
        $importLog->update(['status' => 'PROCESSING', 'progress' => 0]);

        DB::beginTransaction();
        try {
            $importService->run($importLog, $tempPath, false, $importSummary);

            $importLog->update([
                'status'        => count($importSummary['errors']) > 0 ? 'COMPLETED_WITH_ERRORS' : 'COMPLETED',
                'progress'      => 100,
                'completed_at'  => now(),
                'error_message' => count($importSummary['errors']) > 0
                    ? json_encode($importSummary['errors'])
                    : null,
                'note' => $importLog->note . ' | Processed: ' . count($importSummary['tables'])
                    . ' tables, Errors: ' . count($importSummary['errors']),
            ]);

            DB::commit();

            
            if (File::isDirectory($tempPath)) {
                File::deleteDirectory($tempPath);
            }
            $importLog->update(['temp_file_path' => null]);

        } catch (\Exception $e) {
            DB::rollBack();
            $importLog->update([
                'status'        => 'FAILED',
                'error_message' => json_encode([['global_error' => $e->getMessage(), 'line' => $e->getLine()]]),
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $e): void
    {
        $this->importLog->update([
            'status'        => 'FAILED',
            'error_message' => $e->getMessage(),
        ]);
    }
}
