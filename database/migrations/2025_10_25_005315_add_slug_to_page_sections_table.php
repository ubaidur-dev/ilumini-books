<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('section_name');
        });
    }

    


    public function down(): void
    {
        Schema::table('page_sections', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
