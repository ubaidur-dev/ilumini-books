<?php

namespace App\Console\Commands;

use App\Jobs\ExportJob;
use App\Models\ExportLog;
use App\Models\User;
use Illuminate\Console\Command;

class ScheduledExport extends Command
{
    protected $signature   = 'exports:scheduled';
    protected $description = 'Dispatch a scheduled full-backup export of all CMS tables';

    public function handle(): int
    {
        $userId = User::where('is_admin', true)->value('id') ?? 1;

        $log = ExportLog::create([
            'user_id'          => $userId,
            'selected_tables'  => ExportLog::EXPORT_TABLE_SEQUENCES,
            'media_handling'   => 'data_only',
            'status'           => 'PENDING',
            'progress'         => 0,
            'is_backup_available' => false,
            'notes'            => 'Scheduled backup — ' . now()->toDateTimeString(),
        ]);

        ExportJob::dispatch($log);

        $this->info("Scheduled export dispatched (Log ID: {$log->id}).");

        return 0;
    }
}
