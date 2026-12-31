<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExportLog extends Model
{
    use SoftDeletes;
    
    const CMS_TABLE_DEPENDENCIES = [
        "pages" => ["page_sections", "page_section_fields", "page_section_items", "field_data"],
        'page_sections' => ['page_section_fields', "page_section_items", 'field_data'],
        'page_section_items' => ['field_data'],
    ];

    const EXPORT_TABLE_SEQUENCES = [
        'pages',
        'page_sections',
        'page_section_fields',
        'page_section_items',
        'field_data',
    ];

    const EXPORT_TABLES = [
        'CMS Data (Core Content)' => [
            'pages' => 'CMS Pages',
            'page_sections' => 'Page Sections',
            'page_section_fields' => 'Section Fields',
            'page_section_items' => 'Section Items',
            'field_data' => 'Field Data',
        ],

        'Relations / Pivot Tables' => [
            
            'pivot_tables' => 'Generic Pivot Tables',
        ],

        'Media Assets' => [
            'media' => 'Media (Spatie Media Library)',
        ],

        'Meta / Optional Data' => [
            'seo_data' => 'SEO Data',
            'slugs' => 'Slugs',
            'translations' => 'Translations',
        ],
    ];

    



    protected $fillable = [
        'user_id',
        'exported_at',
        'selected_tables',
        'media_handling',
        'backup_file_path',
        'is_backup_available',
        'status',
        'progress',
        'error_message',
        'notes',
        'extras',
    ];

    protected $casts = [
        'selected_tables' => 'array',
        'exported_at' => 'datetime',
        'is_backup_available' => 'boolean',
        'progress' => 'integer',
        'extras' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
