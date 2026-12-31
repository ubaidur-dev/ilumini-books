<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'users',
        'roles',
        'posts',
        'pages',
        'page_sections',
        'page_section_fields',
        'page_section_items',
        'field_data',
        'field_options',
        'field_relations',
        'categories',
        'settings',
        'units',
        'vendors',
        'purchases',
        'purchase_items',
        'orders',
        'order_items',
        'variation_options',
        'import_logs',
        'export_logs',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (!Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->softDeletes();
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropSoftDeletes();
                });
            }
        }
    }
};
