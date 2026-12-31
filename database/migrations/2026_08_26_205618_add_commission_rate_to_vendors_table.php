<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->decimal('commission_rate', 10, 2)->nullable()->after('is_active');
            $table->string('commission_type')->nullable()->after('commission_rate');
        });
    }

    


    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['commission_rate', 'commission_type']);
        });
    }
};
