<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->boolean('is_cms')->default(false)->after('slug');
            $table->string('icon')->nullable()->after('is_cms');
        });
    }

    


    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['is_cms', 'icon']);
        });
    }
};
