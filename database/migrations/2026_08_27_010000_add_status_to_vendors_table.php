<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->after('is_active');
        });

        
        DB::table('vendors')->where('is_active', true)->update(['status' => 'approved']);
    }

    


    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
