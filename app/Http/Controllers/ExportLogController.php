<?php

namespace App\Http\Controllers;

use App\Jobs\BackupImportProcessJob;
use App\Jobs\ExportJob;
use App\Models\ExportLog;
use App\Models\ImportLog;
use App\Services\ExportModuleRegistry;
use App\Services\ExportService;
use App\Services\ImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ExportLogController extends Controller
{
    public function __construct(
        private readonly ExportService $exportService,
        private readonly ImportService $importService,
    ) {}

    public function index()
    {
        $exportLogs = ExportLog::with('user')
            ->latest('exported_at')
            ->paginate(15);

        return view('admin.export.logs.index', compact('exportLogs'));
    }

    public function createSelectiveExport()
    {
        $tableGroups          = ExportLog::EXPORT_TABLES;
        $requiredDependencies = ExportLog::CMS_TABLE_DEPENDENCIES;
        $modules              = ExportModuleRegistry::availableModules();

        $moduleTableCounts = collect($modules)->keys()
            ->mapWithKeys(fn ($module) => [$module => count(ExportModuleRegistry::tablesFor($module))]);

        return view('admin.export.logs.create', compact('tableGroups', 'requiredDependencies', 'modules', 'moduleTableCounts'));
    }

    public function storeSelectiveExport(Request $request)
    {
        $request->validate([
            'module_scope'    => 'required|array|min:1',
            'module_scope.*'  => 'in:' . implode(',', array_keys(ExportModuleRegistry::LABELS)),
            'media_handling'  => 'required|in:files,data_only',
        ], [
            'media_handling.required' => 'Please select how media files should be handled.',
        ]);

        $moduleScopes = $request->input('module_scope');

        if (in_array(ExportModuleRegistry::ALL, $moduleScopes, true)) {
            $moduleScopes = [ExportModuleRegistry::ALL];
        }

        foreach ($moduleScopes as $scope) {
            if (!ExportModuleRegistry::isInstalled($scope)) {
                return redirect()->back()
                    ->with('error', 'One of the selected modules is not installed on this site.')
                    ->withInput();
            }
        }

        $isCmsOnly = $moduleScopes === [ExportModuleRegistry::CMS];

        if ($isCmsOnly && empty($request->input('selected_tables'))) {
            return redirect()->back()
                ->with('error', 'Please select at least one table to export.')
                ->withInput();
        }

        $selectedTables = $isCmsOnly
            ? $request->input('selected_tables')
            : ExportModuleRegistry::tablesForMany($moduleScopes);

        $log = ExportLog::create([
            'user_id'             => Auth::id(),
            'selected_tables'     => $selectedTables,
            'media_handling'      => $request->input('media_handling'),
            'status'              => 'PENDING',
            'progress'            => 0,
            'is_backup_available' => false,
            'notes'               => $request->input('notes'),
            'extras'              => ['module_scope' => $moduleScopes],
        ]);

        ExportJob::dispatch($log);

        return redirect()->route('admin.export.logs.index')
            ->with('success', "Export #$log->id queued. It will appear here when ready.");
    }

    public function reExport(ExportLog $log)
    {
        $selectedTables = is_array($log->selected_tables)
            ? $log->selected_tables
            : json_decode($log->selected_tables, true);

        if (empty($selectedTables)) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'Re-Export failed: no tables recorded in the original log.');
        }

        $newLog = ExportLog::create([
            'user_id'             => Auth::id(),
            'selected_tables'     => $selectedTables,
            'media_handling'      => $log->media_handling,
            'status'              => 'PENDING',
            'progress'            => 0,
            'is_backup_available' => false,
            'notes'               => 'Re-Export from Log ID: ' . $log->id,
            'extras'              => $log->extras,
        ]);

        ExportJob::dispatch($newLog);

        return redirect()->route('admin.export.logs.index')
            ->with('success', "Re-Export #$newLog->id queued (based on Log #$log->id).");
    }

    
    public function status(ExportLog $log)
    {
        return response()->json([
            'status'   => $log->status,
            'progress' => $log->progress,
        ]);
    }

    public function download(ExportLog $log)
    {
        if (!$log->is_backup_available || !$log->backup_file_path) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'The requested backup file is not available or has been deleted.');
        }

        if (!Storage::disk('local')->exists($log->backup_file_path)) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'Backup file found in database but missing from server storage.');
        }

        try {
            return Storage::disk('local')->download($log->backup_file_path, basename($log->backup_file_path));
        } catch (\Exception $e) {
            return redirect()->route('admin.export.logs.index')
                ->with('error', 'Download failed: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, ExportLog $log)
    {
        $logId = $log->id;

        if ($log->backup_file_path && $log->is_backup_available) {
            try {
                Storage::disk('local')->delete($log->backup_file_path);
                $log->update(['is_backup_available' => false, 'backup_file_path' => null]);
            } catch (\Exception $e) {
                return redirect()->route('admin.export.logs.index')
                    ->with('error', 'Could not delete backup file: ' . $e->getMessage());
            }
        }

        if ($request->boolean('permanent_delete')) {
            $log->delete();
        }

        return redirect()->route('admin.export.logs.index')
            ->with('success', "Export log #$logId deleted.");
    }

    public function createImport()
    {
        return view('admin.export.logs.create_import');
    }

    public function storeImport(Request $request)
    {
        $request->validate([
            'backup_file'      => 'required|file|mimes:zip|max:102400',
            'overwrite_records' => 'nullable|boolean',
        ]);

        $file         = $request->file('backup_file');
        $tempDirName  = 'import_temp_' . time() . '_' . uniqid();
        $baseTempPath = storage_path('app/private/temp');
        $specificPath = $baseTempPath . '/' . $tempDirName;
        $diskPath     = 'temp/' . $tempDirName;

        try {
            File::makeDirectory($specificPath, 0775, true);

            $safeFileName = 'upload_' . time() . '.zip';
            $file->move($specificPath, $safeFileName);
            $zipFilePath = $specificPath . '/' . $safeFileName;

            $zip = new ZipArchive();
            if ($zip->open($zipFilePath) !== true) {
                throw new \RuntimeException('Could not open the uploaded ZIP file.');
            }

            $hasDataDir = false;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                if (str_starts_with($zip->getNameIndex($i), 'data/')) {
                    $hasDataDir = true;
                    break;
                }
            }
            if (!$hasDataDir) {
                $zip->close();
                throw new \RuntimeException('The backup file is missing the mandatory "data" directory.');
            }

            $zip->extractTo($specificPath);
            $zip->close();
            File::delete($zipFilePath);

            $importLog = ImportLog::create([
                'user_id'          => Auth::id(),
                'status'           => 'PENDING_PREVIEW',
                'progress'         => 0,
                'temp_file_path'   => $diskPath,
                'uploaded_at'      => now(),
                'overwrite_records' => $request->boolean('overwrite_records'),
                'note'             => $request->input('note'),
            ]);

            return redirect()->route('admin.export.logs.import.preview', $importLog->id)
                ->with('success', 'File uploaded and extracted. Review the tables before restoration.');

        } catch (\Exception $e) {
            if (File::isDirectory($specificPath)) {
                File::deleteDirectory($specificPath);
            }
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage())->withInput();
        }
    }

    public function preview(ImportLog $importLog)
    {
        $tempPath = storage_path('app/private/' . $importLog->temp_file_path);
        $dataPath = $tempPath . '/data';

        if (!File::isDirectory($dataPath)) {
            return redirect()->back()->with('error', 'Extracted data directory not found.');
        }

        $dryRunResult = $this->importService->dryRun($importLog, $tempPath);

        $tableFiles   = [];
        $totalRecords = 0;

        foreach (File::files($dataPath) as $file) {
            $tableName = $file->getFilenameWithoutExtension();
            $content   = json_decode(File::get($file->getPathname()), true);
            $records   = $content['records'] ?? $content;
            $count     = is_array($records) ? count($records) : 0;

            $tableFiles[]  = [
                'table'    => $tableName,
                'count'    => $count,
                'file'     => $file->getFilename(),
                'dry_run'  => $dryRunResult['tables'][$tableName] ?? null,
            ];
            $totalRecords += $count;
        }

        return view('admin.export.logs.import_preview', compact('importLog', 'tableFiles', 'totalRecords'));
    }

    public function confirmImport(Request $request, ImportLog $importLog)
    {
        if ($importLog->status !== 'PENDING_PREVIEW') {
            return redirect()->route('admin.export.logs.import.index')
                ->with('error', 'Import process already started or finished.');
        }

        $dataOnly      = $request->boolean('data_only');
        $restoreTables = $request->input('restore_tables', []);

        $this->runImport($importLog, $dataOnly, $restoreTables);

        return redirect()->route('admin.export.logs.import.index')
            ->with('success', "Import #$importLog->id completed. Check the log for details.");
    }

    
    public function importStatus(ImportLog $importLog)
    {
        return response()->json([
            'status'   => $importLog->status,
            'progress' => $importLog->progress,
        ]);
    }

    public function importLogsIndex()
    {
        $importLogs = ImportLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.export.logs.import_index', compact('importLogs'));
    }

    public function retryImport(ImportLog $importLog)
    {
        if (!$importLog->canBeRetried()) {
            return back()->with('error', 'Cannot retry: temporary files are missing or import is not in failed status.');
        }

        $importLog->update(['status' => 'QUEUED', 'error_message' => null]);
        BackupImportProcessJob::dispatch($importLog);

        return back()->with('success', 'Import job re-queued.');
    }

    public function detailImport(ImportLog $importLog)
    {
        $tempDataPath = storage_path("app/private/{$importLog->temp_file_path}/data");
        $tableFiles   = [];
        $totalRecords = 0;
        $pagesData    = [];

        if (File::exists($tempDataPath)) {
            foreach (File::files($tempDataPath) as $file) {
                if ($file->getExtension() !== 'json') continue;

                $content   = json_decode(File::get($file->getRealPath()), true);
                $records   = $content['records'] ?? $content;
                $count     = is_array($records) ? count($records) : 0;
                $tableName = $file->getFilenameWithoutExtension();

                $tableFiles[]  = ['table' => $tableName, 'count' => $count, 'file' => $file->getFilename()];
                $totalRecords += $count;

                if ($tableName === 'pages') {
                    $pagesData = $records;
                }
            }
        }

        usort($tableFiles, fn ($a, $b) => strcmp($a['table'], $b['table']));

        return view('admin.export.logs.details', compact('importLog', 'tableFiles', 'totalRecords', 'pagesData'));
    }

    private function runImport(ImportLog $importLog, bool $dataOnly, array $onlyTables = []): void
    {
        $tempPath = storage_path('app/private/' . $importLog->temp_file_path);

        $importSummary = ['tables' => [], 'media_stats' => [], 'errors' => []];

        $importLog->update(['status' => 'PROCESSING', 'progress' => 0]);

        DB::beginTransaction();
        try {
            $this->importService->run($importLog, $tempPath, $dataOnly, $importSummary, $onlyTables);

            $skippedRows   = array_sum($importSummary['skipped'] ?? []);
            $skippedMedia  = $importSummary['media_skipped'] ?? 0;
            $skippedTables = $importSummary['skipped_tables'] ?? [];

            $note = 'Imported ' . count($importSummary['tables']) . ' tables and '
                . array_sum($importSummary['media_stats']) . ' media files.';

            if ($skippedRows > 0 || $skippedMedia > 0) {
                $note .= " Skipped {$skippedRows} existing records and {$skippedMedia} existing media files"
                    . ' (enable "Overwrite Records" to replace them).';
            }
            if (!empty($skippedTables)) {
                $note .= ' Tables not installed on this site (skipped): ' . implode(', ', $skippedTables) . '.';
            }

            $importLog->update([
                'status'       => count($importSummary['errors']) > 0 ? 'COMPLETED_WITH_ERRORS' : 'COMPLETED',
                'progress'     => 100,
                'completed_at' => now(),
                'error_message' => count($importSummary['errors']) > 0
                    ? json_encode($importSummary['errors'])
                    : null,
                'extras' => [
                    'stats'            => $importSummary['tables'],
                    'media_stats'      => $importSummary['media_stats'],
                    'media_processed'  => array_sum($importSummary['media_stats']),
                    'skipped'          => $importSummary['skipped'] ?? [],
                    'media_skipped'    => $skippedMedia,
                    'skipped_tables'   => $skippedTables,
                ],
                'note' => $note,
            ]);

            DB::commit();

            if (File::isDirectory($tempPath)) {
                File::deleteDirectory($tempPath);
            }
            $importLog->update(['temp_file_path' => null]);

        } catch (\Exception $e) {
            DB::rollBack();
            $importLog->update(['status' => 'FAILED', 'error_message' => $e->getMessage()]);
            throw $e;
        }
    }
}
