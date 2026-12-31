<?php

namespace App\Services;

use App\Models\ExportLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class ExportService
{
    public function export(
        array $selectedTables,
        string $mediaHandling,
        ?string $notes,
        int $userId,
        ?callable $onProgress = null,
        string|array $moduleScope = ExportModuleRegistry::CMS
    ): ExportLog {
        $moduleScopes = (array) $moduleScope;
        $selectedTables = $this->resolveDependencies($selectedTables, $moduleScopes);

        $log = ExportLog::create([
            'user_id'          => $userId,
            'exported_at'      => now(),
            'selected_tables'  => $selectedTables,
            'media_handling'   => $mediaHandling,
            'status'           => 'PROCESSING',
            'progress'         => 0,
            'is_backup_available' => false,
            'notes'            => $notes,
            'extras'           => ['module_scope' => $moduleScopes],
        ]);

        try {
            $this->buildZip($log, $selectedTables, $mediaHandling, $onProgress, $moduleScopes);
        } catch (\Throwable $e) {
            $log->update(['status' => 'FAILED', 'error_message' => Str::limit($e->getMessage(), 1000)]);
            throw $e;
        }

        return $log->fresh();
    }

    public function run(ExportLog $exportLog, ?callable $onProgress = null): void
    {
        $exportLog->update(['status' => 'PROCESSING', 'progress' => 0]);

        $moduleScopes = (array) ($exportLog->extras['module_scope'] ?? ExportModuleRegistry::CMS);

        $selectedTables = is_array($exportLog->selected_tables)
            ? $exportLog->selected_tables
            : json_decode($exportLog->selected_tables, true);

        $selectedTables = $this->resolveDependencies($selectedTables, $moduleScopes);

        try {
            $this->buildZip($exportLog, $selectedTables, $exportLog->media_handling, $onProgress, $moduleScopes);
        } catch (\Throwable $e) {
            $exportLog->update(['status' => 'FAILED', 'error_message' => Str::limit($e->getMessage(), 1000)]);
            throw $e;
        }
    }

    
    
    

    private function buildZip(
        ExportLog $log,
        array $selectedTables,
        string $mediaHandling,
        ?callable $onProgress,
        array $moduleScopes = [ExportModuleRegistry::CMS]
    ): void {
        $isCmsOnly = $moduleScopes === [ExportModuleRegistry::CMS];
        $tempDirName = 'export_temp_' . time() . '_' . $log->id;
        $tempPath    = storage_path('app/temp/' . $tempDirName);
        $dataPath    = $tempPath . '/data';
        $mediaPath   = $tempPath . '/media';
        $zipFilePath = null;

        File::makeDirectory($dataPath, 0775, true);
        if ($mediaHandling === 'files') {
            File::makeDirectory($mediaPath, 0775, true);
        }

        try {
            $totalSteps = count($selectedTables) + ($mediaHandling === 'files' ? 1 : 0) + 1;
            $step = 0;

            foreach ($selectedTables as $tableName) {
                $records = $tableName === 'pages' && $isCmsOnly
                    ? $this->exportPagesBatched()
                    : $this->exportGenericTable($tableName);

                file_put_contents("{$dataPath}/{$tableName}.json", json_encode([
                    'table_name'       => $tableName,
                    'records'          => $records,
                    'records_exported' => count($records),
                ], JSON_PRETTY_PRINT));

                $step++;
                if ($onProgress) {
                    $onProgress((int) ($step / $totalSteps * 80), "Exported {$tableName}");
                }
            }

            file_put_contents("{$tempPath}/manifest.json", json_encode([
                'module_scope' => $moduleScopes,
                'tables'       => $selectedTables,
            ], JSON_PRETTY_PRINT));

            if ($mediaHandling === 'files') {
                $this->exportMedia($selectedTables, $mediaPath);
                $step++;
                if ($onProgress) {
                    $onProgress((int) ($step / $totalSteps * 80), 'Exported media files');
                }
            }

            $fileName    = 'export_' . now()->format('Ymd_His') . '_' . uniqid() . '.zip';
            $zipFilePath = storage_path('app/private/exports/' . $fileName);

            File::ensureDirectoryExists(storage_path('app/private/exports'));

            $zip = new ZipArchive();
            if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Could not create ZIP archive.');
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($tempPath),
                \RecursiveIteratorIterator::LEAVES_ONLY
            );
            foreach ($iterator as $file) {
                if (!$file->isDir()) {
                    $entryPath = substr($file->getPathname(), strlen($tempPath) + 1);
                    $zip->addFile($file->getPathname(), $entryPath);
                }
            }
            $zip->close();

            $log->update([
                'backup_file_path'    => 'exports/' . $fileName,
                'is_backup_available' => true,
                'exported_at'         => now(),
                'status'              => 'COMPLETED',
                'progress'            => 100,
            ]);

            if ($onProgress) $onProgress(100, 'Done');

        } finally {
            $this->cleanupTempDirectory($tempPath);
            if ($zipFilePath && !Storage::disk('local')->exists('exports/' . basename($zipFilePath))) {
                @unlink($zipFilePath);
            }
        }
    }

    
    
    

    private function exportPagesBatched(): array
    {
        $pages = DB::table('pages')->orderBy('id')->get();
        if ($pages->isEmpty()) return [];

        $pageIds    = $pages->pluck('id')->all();
        $sections   = DB::table('page_sections')->whereIn('page_id', $pageIds)->get()->groupBy('page_id');
        $sectionIds = $sections->flatten()->pluck('id')->all();

        $fields    = DB::table('page_section_fields')->whereIn('page_section_id', $sectionIds)->get()->groupBy('page_section_id');
        $items     = DB::table('page_section_items')->whereIn('page_section_id', $sectionIds)->get()->groupBy('page_section_id');
        $fieldIds  = $fields->flatten()->pluck('id')->all();
        $itemIds   = $items->flatten()->pluck('id')->all();

        $fieldData  = DB::table('field_data')->whereIn('page_section_field_id', $fieldIds)->get()->groupBy('page_section_field_id');
        $itemData   = DB::table('field_data')->whereIn('item_id', $itemIds)->get()->groupBy('item_id');

        $records = [];
        foreach ($pages as $page) {
            $pageArray = (array) $page;
            $pageSections = $sections->get($page->id, collect());

            $pageArray['page_sections'] = $pageSections->map(function ($section) use ($fields, $items, $fieldData, $itemData) {
                $sectionArray = (array) $section;

                $sectionArray['page_section_fields'] = $fields->get($section->id, collect())
                    ->map(function ($field) use ($section, $fieldData) {
                        $fieldArray = (array) $field;
                        if (!$section->is_listable) {
                            $fieldArray['field_data'] = $fieldData->get($field->id, collect())
                                ->map(fn ($d) => $this->rewriteStorageUrl((array) $d))
                                ->values()->all();
                        }
                        return $fieldArray;
                    })->values()->all();

                $sectionArray['page_section_items'] = $items->get($section->id, collect())
                    ->map(function ($item) use ($itemData) {
                        $itemArray = (array) $item;
                        $itemArray['field_data'] = $itemData->get($item->id, collect())
                            ->map(fn ($d) => $this->rewriteStorageUrl((array) $d))
                            ->values()->all();
                        return $itemArray;
                    })->values()->all();

                return $sectionArray;
            })->values()->all();

            $records[] = $pageArray;
        }

        return $records;
    }

    private function exportGenericTable(string $tableName): array
    {
        $query = DB::table($tableName);
        if (Schema::hasColumn($tableName, 'id')) {
            $query->orderBy('id');
        }

        return $query->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }

    private function rewriteStorageUrl(array $dataArray): array
    {
        if (isset($dataArray['value']) && str_contains($dataArray['value'], '/storage/')) {
            $parts = explode('/storage/', $dataArray['value']);
            $dataArray['value'] = 'media/' . end($parts);
        }
        return $dataArray;
    }

    
    
    

    private function exportMedia(array $selectedTables, string $mediaPath): void
    {
        $processedPaths = [];
        $mediaIndex      = [];

        foreach ($selectedTables as $tableName) {
            if (!Schema::hasColumn($tableName, 'id')) continue;

            $modelClass = ExportModuleRegistry::modelClassFor($tableName);
            if (!$modelClass || !is_subclass_of($modelClass, \Spatie\MediaLibrary\HasMedia::class)) continue;

            $exportedIds = DB::table($tableName)->pluck('id')->all();
            if (empty($exportedIds)) continue;

            $exportedIds = array_flip($exportedIds);

            DB::table('media')
                ->where('model_type', $modelClass)
                ->get()
                ->filter(fn ($media) => isset($exportedIds[$media->model_id]))
                ->each(function ($media) use ($mediaPath, &$processedPaths, &$mediaIndex, $tableName) {
                    $relativePath = "{$media->id}/{$media->file_name}";
                    $src = storage_path("app/public/{$relativePath}");
                    if (!File::exists($src)) return;
                    $dest = "{$mediaPath}/{$media->id}";
                    File::ensureDirectoryExists($dest);
                    File::copy($src, "{$dest}/{$media->file_name}");
                    $processedPaths[] = $relativePath;

                    $mediaIndex[] = [
                        'table' => $tableName,
                        'model_id' => $media->model_id,
                        'collection_name' => $media->collection_name,
                        'media_id' => $media->id,
                        'file_name' => $media->file_name,
                    ];
                });
        }

        if (!empty($mediaIndex)) {
            file_put_contents(dirname($mediaPath) . '/media-index.json', json_encode($mediaIndex, JSON_PRETTY_PRINT));
        }

        if (!in_array('pages', $selectedTables)) return;

        $pageIds    = DB::table('pages')->pluck('id');
        $sectionIds = DB::table('page_sections')->whereIn('page_id', $pageIds)->pluck('id');

        DB::table('field_data')
            ->where('value', 'LIKE', '%/storage/%')
            ->where(function ($q) use ($sectionIds) {
                $q->whereIn('item_id', function ($s) use ($sectionIds) {
                    $s->select('id')->from('page_section_items')->whereIn('page_section_id', $sectionIds);
                })->orWhereIn('page_section_field_id', function ($s) use ($sectionIds) {
                    $s->select('id')->from('page_section_fields')->whereIn('page_section_id', $sectionIds);
                });
            })
            ->get()
            ->each(function ($entry) use ($mediaPath, &$processedPaths) {
                $parts        = explode('/storage/', $entry->value);
                $relativePath = end($parts);
                if (in_array($relativePath, $processedPaths)) return;
                $src = storage_path("app/public/{$relativePath}");
                if (!File::exists($src)) return;
                $info = pathinfo($relativePath);
                $dest = "{$mediaPath}/{$info['dirname']}";
                File::ensureDirectoryExists($dest);
                File::copy($src, "{$dest}/{$info['basename']}");
                $processedPaths[] = $relativePath;
            });
    }

    
    
    

    private function resolveDependencies(array $selectedTables, array $moduleScopes = [ExportModuleRegistry::CMS]): array
    {
        if ($moduleScopes !== [ExportModuleRegistry::CMS]) {
            return array_values(array_unique($selectedTables));
        }

        $deps = ExportLog::CMS_TABLE_DEPENDENCIES;
        $resolved = $selectedTables;

        foreach ($selectedTables as $table) {
            if (isset($deps[$table])) {
                foreach ($deps[$table] as $required) {
                    if (!in_array($required, $resolved)) {
                        $resolved[] = $required;
                    }
                }
            }
        }

        $seq = ExportLog::EXPORT_TABLE_SEQUENCES;
        usort($resolved, fn ($a, $b) => (array_search($a, $seq) ?? 999) <=> (array_search($b, $seq) ?? 999));

        return array_values(array_unique($resolved));
    }

    private function cleanupTempDirectory(string $dir): void
    {
        if (is_dir($dir)) {
            File::deleteDirectory($dir);
        }
    }
}
