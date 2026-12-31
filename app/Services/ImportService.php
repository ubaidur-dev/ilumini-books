<?php

namespace App\Services;

use App\Models\ExportLog;
use App\Models\FieldData;
use App\Models\ImportLog;
use App\Models\PageSectionField;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ImportService
{
    private ImportLog $importLog;
    private array $schemaCache = [];
    private array $tableExistsCache = [];
    private array $columnExistsCache = [];

    public function run(
        ImportLog $importLog,
        string $tempPath,
        bool $dataOnly,
        array &$importSummary,
        array $onlyTables = []
    ): void {
        $this->importLog = $importLog;
        $this->schemaCache = [];
        $this->tableExistsCache = [];
        $this->columnExistsCache = [];

        if ($this->detectScope($tempPath) !== [ExportModuleRegistry::CMS]) {
            $this->runGeneric($tempPath, $dataOnly, $importSummary, $onlyTables);
            return;
        }

        $allFiles = collect(File::files($tempPath . '/data'))
            ->keyBy(fn ($f) => $f->getFilenameWithoutExtension());

        $sequence = ExportLog::EXPORT_TABLE_SEQUENCES;

        if ($allFiles->has('pages') && (empty($onlyTables) || in_array('pages', $onlyTables))) {
            $sequence = ['pages'];
        }

        if (!empty($onlyTables)) {
            $sequence = array_values(array_filter($sequence, fn ($t) => in_array($t, $onlyTables)));
        }

        $backupFiles = collect($sequence)
            ->map(fn ($tableName) => $allFiles->get($tableName))
            ->filter();

        $mapping = [];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        try {
            foreach ($backupFiles as $backupFile) {
                $tableName = $backupFile->getFilenameWithoutExtension();
                try {
                    $fileData = json_decode(File::get($backupFile->getRealPath()), true);
                    $records  = $fileData['records'] ?? $fileData;

                    if (is_array($records) && !empty($records)) {
                        $this->insertRecord($tableName, $records, $tempPath, $mapping, $dataOnly, $importSummary);
                    }
                } catch (\Exception $e) {
                    $importSummary['errors'][] = "Table {$tableName}: " . $e->getMessage();
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function runGeneric(string $tempPath, bool $dataOnly, array &$importSummary, array $onlyTables): void
    {
        $allFiles = collect(File::files($tempPath . '/data'))
            ->keyBy(fn ($f) => $f->getFilenameWithoutExtension());

        $orderedTables = array_values(array_unique(array_merge(
            ExportModuleRegistry::MODULE_TABLES[ExportModuleRegistry::CMS],
            ExportModuleRegistry::MODULE_TABLES[ExportModuleRegistry::ECOMMERCE],
            ExportModuleRegistry::MODULE_TABLES[ExportModuleRegistry::SERVICES],
            ExportModuleRegistry::MODULE_TABLES[ExportModuleRegistry::MULTI_VENDOR],
            $allFiles->keys()->all()
        )));

        if (!empty($onlyTables)) {
            $orderedTables = array_values(array_filter($orderedTables, fn ($t) => in_array($t, $onlyTables)));
        }

        $mapping = [];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        try {
            foreach ($orderedTables as $tableName) {
                $backupFile = $allFiles->get($tableName);
                if (!$backupFile) continue;

                if (in_array($tableName, ExportModuleRegistry::SKIPPED_TABLES, true)) continue;

                if (!$this->tableExists($tableName)) {
                    $importSummary['skipped_tables'][] = $tableName;
                    continue;
                }

                try {
                    $records = $this->readRecords($backupFile->getRealPath());
                    if (!empty($records)) {
                        $this->insertRecord($tableName, $records, $tempPath, $mapping, $dataOnly, $importSummary);
                    }
                } catch (\Exception $e) {
                    $importSummary['errors'][] = "Table {$tableName}: " . $e->getMessage();
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (!$dataOnly) {
            if (File::exists($tempPath . '/media-index.json')) {
                $this->restoreModuleMedia($tempPath, $mapping, $importSummary);
            } else {
                $this->restoreMediaFiles($tempPath . '/media', $this->importLog->overwrite_records, $importSummary);
            }
        }
    }

    private function restoreModuleMedia(string $tempPath, array $mapping, array &$importSummary): void
    {
        $index = json_decode(File::get($tempPath . '/media-index.json'), true);
        if (!is_array($index)) return;

        $overwrite = $this->importLog->overwrite_records;

        foreach ($index as $entry) {
            $table       = $entry['table'] ?? null;
            $oldModelId  = $entry['model_id'] ?? null;
            $collection  = $entry['collection_name'] ?? null;
            $mediaId     = $entry['media_id'] ?? null;
            $fileName    = $entry['file_name'] ?? null;
            if (!$table || !$oldModelId || !$collection || !$mediaId || !$fileName) continue;

            $modelClass = ExportModuleRegistry::modelClassFor($table);
            if (!$modelClass) continue;

            $mapKey = Str::singular($table) . '_id';
            $newId  = $mapping[$mapKey][$oldModelId] ?? $oldModelId;

            $model = $modelClass::find($newId);
            if (!$model) continue;

            if (!$overwrite && $model->getMedia($collection)->isNotEmpty()) {
                $importSummary['media_skipped'] = ($importSummary['media_skipped'] ?? 0) + 1;
                continue;
            }

            $sourceFile = $tempPath . "/media/{$mediaId}/{$fileName}";
            if (!File::exists($sourceFile)) continue;

            try {
                if ($overwrite) {
                    $model->clearMediaCollection($collection);
                }
                $model->addMedia($sourceFile)->preservingOriginal()->toMediaCollection($collection);
                $importSummary['media_stats'][class_basename($modelClass)]
                    = ($importSummary['media_stats'][class_basename($modelClass)] ?? 0) + 1;
            } catch (\Exception $e) {
                $importSummary['errors'][] = "Media for {$table}#{$newId}: " . $e->getMessage();
            }
        }
    }

    private function detectScope(string $tempPath): array
    {
        $manifest = $tempPath . '/manifest.json';
        if (!File::exists($manifest)) {
            return [ExportModuleRegistry::CMS];
        }

        $scope = json_decode(File::get($manifest), true)['module_scope'] ?? ExportModuleRegistry::CMS;

        return (array) $scope;
    }

    private function readRecords(string $path): array
    {
        $data    = json_decode(File::get($path), true);
        $records = $data['records'] ?? $data;

        return is_array($records) ? array_values(array_filter($records, 'is_array')) : [];
    }

    private function restoreMediaFiles(string $mediaDir, bool $overwrite, array &$importSummary): void
    {
        if (!File::isDirectory($mediaDir)) return;

        foreach (File::allFiles($mediaDir) as $file) {
            $relative = ltrim(substr($file->getPathname(), strlen($mediaDir)), '/');
            $dest     = storage_path('app/public/' . $relative);

            if (File::exists($dest) && !$overwrite) {
                $importSummary['media_skipped'] = ($importSummary['media_skipped'] ?? 0) + 1;
                continue;
            }

            File::ensureDirectoryExists(dirname($dest));
            File::copy($file->getPathname(), $dest);
            $importSummary['media_stats']['Files'] = ($importSummary['media_stats']['Files'] ?? 0) + 1;
        }
    }

    public function dryRun(ImportLog $importLog, string $tempPath): array
    {
        $this->importLog = $importLog;
        $this->schemaCache = [];
        $this->tableExistsCache = [];
        $this->columnExistsCache = [];

        $allFiles = collect(File::files($tempPath . '/data'))
            ->keyBy(fn ($f) => $f->getFilenameWithoutExtension());

        $result = ['tables' => [], 'total_records' => 0];

        $scope = $this->detectScope($tempPath);
        $tableList = $scope === [ExportModuleRegistry::CMS]
            ? ExportLog::EXPORT_TABLE_SEQUENCES
            : $allFiles->keys()->all();

        foreach ($tableList as $tableName) {
            $backupFile = $allFiles->get($tableName);
            if (!$backupFile || in_array($tableName, ExportModuleRegistry::SKIPPED_TABLES, true)) continue;

            if (!$this->tableExists($tableName)) {
                $result['tables'][$tableName] = ['error' => 'This table\'s package is not installed on this site — it will be skipped.'];
                continue;
            }

            try {
                $fileData = json_decode(File::get($backupFile->getRealPath()), true);
                $records  = $fileData['records'] ?? $fileData;
                if (!is_array($records)) continue;

                $stats = ['insert' => 0, 'update' => 0, 'skip' => 0];
                $validColumns    = $this->getColumns($tableName);
                $uniqueIdentifier = $this->getUniqueIdentifier($tableName, $validColumns);

                foreach ($records as $record) {
                    if (!is_array($record)) continue;

                    $oldId      = $record['id'] ?? null;
                    $attributes = array_filter(
                        $record,
                        fn ($k) => in_array($k, $validColumns),
                        ARRAY_FILTER_USE_KEY
                    );
                    unset($attributes['id']);

                    $existingId = $this->findExistingRecordId($tableName, $attributes, $uniqueIdentifier, $oldId);

                    if ($existingId) {
                        if ($importLog->overwrite_records) {
                            $stats['update']++;
                        } else {
                            $stats['skip']++;
                        }
                    } else {
                        $stats['insert']++;
                    }

                    $result['total_records']++;
                }

                $result['tables'][$tableName] = $stats;
            } catch (\Exception $e) {
                $result['tables'][$tableName] = ['error' => $e->getMessage()];
            }
        }

        return $result;
    }

    private function getColumns(string $tableName): array
    {
        return $this->schemaCache[$tableName] ??= Schema::getColumnListing($tableName);
    }

    private function tableExists(string $table): bool
    {
        return $this->tableExistsCache[$table] ??= Schema::hasTable($table);
    }

    private function columnExists(string $table, string $column): bool
    {
        $key = "{$table}.{$column}";
        return $this->columnExistsCache[$key] ??= Schema::hasColumn($table, $column);
    }

    private function insertRecord(
        string $tableName,
        array $records,
        string $tempPath,
        array &$mapping,
        bool $dataOnly,
        array &$importSummary
    ): void {
        $shouldOverwrite = $this->importLog->overwrite_records;

        foreach ($records as $record) {
            if (!is_array($record)) continue;

            $oldId        = $record['id'] ?? null;
            $validColumns = $this->getColumns($tableName);
            $attributes   = [];
            $nestedData   = [];

            foreach ($record as $key => $value) {
                if (in_array($key, $validColumns)) {
                    $attributes[$key] = (str_ends_with($key, '_id') && isset($mapping[$key][$value]))
                        ? $mapping[$key][$value]
                        : $value;
                } elseif (is_array($value)) {
                    $nestedData[$key] = $value;
                }
            }
            unset($attributes['id']);

            if (!$this->columnExists($tableName, 'id')) {
                if ($this->pivotRowExists($tableName, $attributes)) {
                    $importSummary['skipped'][$tableName] = ($importSummary['skipped'][$tableName] ?? 0) + 1;
                    continue;
                }
                $this->handleInsert($tableName, $attributes);
                $importSummary['tables'][$tableName] = ($importSummary['tables'][$tableName] ?? 0) + 1;
                continue;
            }

            $uniqueIdentifier = $this->getUniqueIdentifier($tableName, $validColumns);
            $existingId       = $this->findExistingRecordId($tableName, $attributes, $uniqueIdentifier, $oldId);

            if ($existingId) {
                if (!$shouldOverwrite) {
                    $importSummary['skipped'][$tableName] = ($importSummary['skipped'][$tableName] ?? 0) + 1;
                    continue;
                }
                $newId = $this->handleUpdate($tableName, $existingId, $attributes);
            } else {
                $newId = $this->handleInsert($tableName, $attributes);
            }

            $importSummary['tables'][$tableName] = ($importSummary['tables'][$tableName] ?? 0) + 1;

            if ($oldId && $newId) {
                $mapping[Str::singular($tableName) . '_id'][$oldId] = $newId;
            }

            $this->processRecordMedia($tableName, $newId, $attributes, $tempPath, $dataOnly, $importSummary);
            $this->processNestedData($tableName, $newId, $nestedData, $tempPath, $mapping, $dataOnly, $importSummary);
        }
    }

    private function handleUpdate(string $tableName, int $existingId, array $attributes): int
    {
        if ($tableName === 'pages') {
            $sectionIds = DB::table('page_sections')->where('page_id', $existingId)->pluck('id');
            $fieldIds   = DB::table('page_section_fields')->whereIn('page_section_id', $sectionIds)->pluck('id');
            $itemIds    = DB::table('page_section_items')->whereIn('page_section_id', $sectionIds)->pluck('id');

            foreach (DB::table('field_data')->whereIn('page_section_field_id', $fieldIds)->pluck('id') as $fdId) {
                if ($model = FieldData::find($fdId)) {
                    $model->clearMediaCollection('section-items');
                    $model->clearMediaCollection('content_images');
                    $model->clearMediaCollection('page-images');
                }
            }

            foreach (DB::table('field_data')->whereIn('item_id', $itemIds)->pluck('id') as $fdId) {
                if ($model = FieldData::find($fdId)) {
                    $model->clearMediaCollection('section-items');
                }
            }

            DB::table('field_data')->whereIn('page_section_field_id', $fieldIds)->delete();
            DB::table('field_data')->whereIn('item_id', $itemIds)->delete();
            DB::table('page_section_items')->whereIn('page_section_id', $sectionIds)->delete();
            DB::table('page_section_fields')->whereIn('page_section_id', $sectionIds)->delete();
            DB::table('page_sections')->where('page_id', $existingId)->delete();
            DB::table('pages')->where('id', $existingId)->delete();

            return DB::table('pages')->insertGetId($attributes);
        }

        DB::table($tableName)->where('id', $existingId)->update($attributes);
        return $existingId;
    }

    private function handleInsert(string $tableName, array $attributes): int
    {
        return DB::table($tableName)->insertGetId($attributes);
    }

    private const SCOPED_UNIQUE_IDENTIFIERS = [
        'page_section_fields' => 'page_section_id',
        'product_variations'  => 'product_id',
        'service_packages'    => 'service_id',
    ];

    private const NAME_IS_UNIQUE_IDENTIFIER_FOR = [
        'units',
        'vendors',
        'subscription_packages',
        'product_variations',
        'service_packages',
    ];

    private function findExistingRecordId(
        string $tableName,
        array $attributes,
        ?string $uniqueIdentifier,
        mixed $oldId
    ): ?int {
        if ($uniqueIdentifier && isset($attributes[$uniqueIdentifier])) {
            $query = DB::table($tableName)->where($uniqueIdentifier, $attributes[$uniqueIdentifier]);

            $scopeColumn = self::SCOPED_UNIQUE_IDENTIFIERS[$tableName] ?? null;
            if ($scopeColumn && isset($attributes[$scopeColumn])) {
                $query->where($scopeColumn, $attributes[$scopeColumn]);
            }

            return $query->value('id');
        }

        if ($oldId) {
            return DB::table($tableName)->where('id', $oldId)->value('id');
        }

        return null;
    }

    private function pivotRowExists(string $tableName, array $attributes): bool
    {
        if (empty($attributes)) return false;

        $query = DB::table($tableName);
        foreach ($attributes as $column => $value) {
            $query->where($column, $value);
        }

        return $query->exists();
    }

    private function processRecordMedia(
        string $tableName,
        ?int $newId,
        array $attributes,
        string $tempPath,
        bool $dataOnly,
        array &$importSummary
    ): void {
        if ($dataOnly || !$newId || $tableName !== 'field_data') return;

        if (isset($attributes['value']) && str_starts_with($attributes['value'], 'media/')) {
            $modelClass = $this->processSpatieMedia($newId, $attributes['value'], $tempPath);
            if ($modelClass) {
                $importSummary['media_stats'][$modelClass] = ($importSummary['media_stats'][$modelClass] ?? 0) + 1;
            }
        }
    }

    private function processNestedData(
        string $tableName,
        ?int $newId,
        array $nestedData,
        string $tempPath,
        array &$mapping,
        bool $dataOnly,
        array &$importSummary
    ): void {
        foreach ($nestedData as $childTable => $childRecords) {
            if (!$this->tableExists($childTable)) continue;

            $foreignKey = $this->resolveForeignKey($tableName, $childTable);
            if (!$foreignKey || !$newId) continue;

            $preparedChildren = collect($childRecords)->map(function ($child) use ($foreignKey, $newId) {
                $child[$foreignKey] = $newId;
                return $child;
            })->toArray();

            $this->insertRecord($childTable, $preparedChildren, $tempPath, $mapping, $dataOnly, $importSummary);
        }
    }

    private function processSpatieMedia(int $fieldDataId, string $relativeZipPath, string $tempPath): ?string
    {
        try {
            $fieldDataRecord = DB::table('field_data')->find($fieldDataId);
            if (!$fieldDataRecord) return null;

            $fullSourcePath = $this->resolveMediaFilePath($tempPath, $relativeZipPath);
            if (!$fullSourcePath || !File::exists($fullSourcePath)) return null;

            if ($fieldDataRecord->item_id) {
                $model      = FieldData::find($fieldDataId);
                $collection = 'section-items';
            } else {
                $model      = PageSectionField::find($fieldDataRecord->page_section_field_id);
                $collection = 'page-images';
            }

            if (!$model) return null;

            $media = $model->addMedia($fullSourcePath)
                ->preservingOriginal()
                ->toMediaCollection($collection);

            DB::table('field_data')
                ->where('id', $fieldDataId)
                ->update(['value' => asset($media->getUrl())]);

            return class_basename($model);
        } catch (\Exception $e) {
            Log::error("Media Import Error for field_data#{$fieldDataId}: " . $e->getMessage());
            return null;
        }
    }

    private function resolveMediaFilePath(string $tempPath, string $relativeZipPath): ?string
    {
        $direct = rtrim($tempPath, '/') . '/' . ltrim($relativeZipPath, '/');
        if (File::exists($direct)) return $direct;

        foreach (File::directories($tempPath) as $dir) {
            $path = $dir . '/' . ltrim($relativeZipPath, '/');
            if (File::exists($path)) return $path;
        }

        return null;
    }

    private function resolveForeignKey(string $parentTable, string $childTable): ?string
    {
        $parts       = explode('_', $parentTable);
        $fullSingular  = Str::singular($parentTable) . '_id';
        $shortSingular = Str::singular(end($parts)) . '_id';

        if ($this->columnExists($childTable, $fullSingular)) return $fullSingular;
        if ($this->columnExists($childTable, $shortSingular)) return $shortSingular;

        return null;
    }

    private function getUniqueIdentifier(string $tableName, array $columns): ?string
    {
        if ($tableName === 'field_data') return null;
        if (in_array('slug', $columns)) return 'slug';
        if (in_array('field_name', $columns)) return 'field_name';
        if (in_array($tableName, self::NAME_IS_UNIQUE_IDENTIFIER_FOR, true) && in_array('name', $columns)) return 'name';
        if ($tableName === 'vendor_payouts' && in_array('gateway_reference', $columns)) return 'gateway_reference';
        return null;
    }
}
