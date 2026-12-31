<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('country_shipping_rates', function (Blueprint $table) {
            $table->decimal('tax_rate', 10, 2)->nullable()->after('rate');
        });

        Schema::table('state_shipping_rates', function (Blueprint $table) {
            $table->decimal('tax_rate', 10, 2)->nullable()->after('rate');
        });

        Schema::table('city_shipping_rates', function (Blueprint $table) {
            $table->decimal('tax_rate', 10, 2)->nullable()->after('rate');
        });
    }

    public function down(): void
    {
        Schema::table('country_shipping_rates', function (Blueprint $table) {
            $table->dropColumn('tax_rate');
        });

        Schema::table('state_shipping_rates', function (Blueprint $table) {
            $table->dropColumn('tax_rate');
        });

        Schema::table('city_shipping_rates', function (Blueprint $table) {
            $table->dropColumn('tax_rate');
        });
    }
};
