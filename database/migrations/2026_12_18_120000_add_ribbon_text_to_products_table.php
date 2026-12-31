<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        
        
        
        
        
        if (!Schema::hasColumn('products', 'ribbon_text')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('ribbon_text')->nullable()->after('features');
            });
        }
    }

    


    public function down(): void
    {
        if (Schema::hasColumn('products', 'ribbon_text')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('ribbon_text');
            });
        }
    }
};
