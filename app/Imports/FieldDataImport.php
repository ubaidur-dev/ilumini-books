<?php

namespace App\Imports;

use App\Models\FieldData;
use App\Models\PageSectionItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileCannotBeAdded;

class FieldDataImport implements ToCollection, WithHeadingRow
{
    protected $fieldMap;
    protected $sectionId;
    protected $totalImported = 0;

    public function __construct(array $fieldMap, int $sectionId)
    {
        $this->fieldMap = $fieldMap;
        $this->sectionId = $sectionId;
    }

    public function collection(Collection $rows)
    {
        $currentMaxOrder = PageSectionItem::where('page_section_id', $this->sectionId)->max('order') ?? 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                $item = PageSectionItem::create([
                    'page_section_id' => $this->sectionId,
                    'order' => ++$currentMaxOrder,
                ]);

                foreach ($this->fieldMap as $csvHeader => $mapEntry) {
                    $csvKey = strtolower(str_replace(' ', '_', $csvHeader));

                    if (!$row->has($csvKey)) continue;

                    $csvValue = $row[$csvKey];
                    $dbFieldType = $mapEntry['type'];

                    
                    
                    
                    
                    
                    
                    $fieldDataRecord = $item->fieldData()->create([
                        'page_section_field_id' => $mapEntry['id'],
                        'value' => $csvValue ?? '',
                    ]);

                    if ($dbFieldType === 'image' && $mapEntry['download_media'] == 1 && !empty($csvValue)) {
                        if (filter_var($csvValue, FILTER_VALIDATE_URL)) {
                            try {
                                $fieldDataRecord->addMediaFromUrl($csvValue)
                                    ->toMediaCollection('section-items');
                                
                                
                                $fieldDataRecord->value = $fieldDataRecord->getFirstMediaUrl('section-items');
                                $fieldDataRecord->save();
                            } catch (FileCannotBeAdded $e) {
                                Log::warning("CSV image import skipped: {$csvValue} — " . $e->getMessage());
                                $fieldDataRecord->value = '';
                                $fieldDataRecord->save();
                            }
                        } else {
                            $fieldDataRecord->value = '';
                            $fieldDataRecord->save();
                        }
                    }
                }

                $this->totalImported++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception("Import failed on row " . ($this->totalImported + 1) . ": " . $e->getMessage());
        }
    }

    public function getImportedCount(): int
    {
        return $this->totalImported;
    }
}
