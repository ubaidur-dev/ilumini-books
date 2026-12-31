<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::table('subscription_packages', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('priority_rank')
                ->constrained('categories')->nullOnDelete();
        });
    }

    


    public function down(): void
    {
        Schema::table('subscription_packages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
    }
};
