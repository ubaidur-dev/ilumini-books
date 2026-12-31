<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('export_logs', function (Blueprint $table) {
            $table->string('status')->default('COMPLETED')->nullable()->after('is_backup_available');
            $table->unsignedTinyInteger('progress')->default(100)->after('status');
            $table->text('error_message')->nullable()->after('progress');
        });

        Schema::table('import_logs', function (Blueprint $table) {
            $table->unsignedTinyInteger('progress')->default(0)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('export_logs', function (Blueprint $table) {
            $table->dropColumn(['status', 'progress', 'error_message']);
        });

        Schema::table('import_logs', function (Blueprint $table) {
            $table->dropColumn('progress');
        });
    }
};
