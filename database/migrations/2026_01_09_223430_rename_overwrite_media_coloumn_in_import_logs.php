<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::table('import_logs', function (Blueprint $table) {
            $table->renameColumn('overwrite_media', 'overwrite_records');
        });
    }

    


    public function down(): void
    {
        Schema::table('import_logs', function (Blueprint $table) {
            $table->renameColumn('overwrite_records', 'overwrite_media');
        });
    }
};
