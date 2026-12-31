<?php

namespace App\Console\Commands;

use App\Models\ExportLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneExportFiles extends Command
{
    protected $signature = 'exports:prune {--days=30 : Delete exports older than this many days}';
    protected $description = 'Delete export files and logs older than the specified number of days';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $logs = ExportLog::where('exported_at', '<', $cutoff)
            ->where('is_backup_available', true)
            ->get();

        $pruned = 0;

        foreach ($logs as $log) {
            try {
                Storage::disk('local')->delete($log->backup_file_path);
            } catch (\Exception $e) {
                $this->warn("Could not delete file for log #{$log->id}: " . $e->getMessage());
            }

            $log->update([
                'is_backup_available' => false,
                'backup_file_path' => null,
            ]);

            $pruned++;
        }

        $this->info("Pruned {$pruned} export file(s) older than {$days} day(s).");

        return 0;
    }
}
