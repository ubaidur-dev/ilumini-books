<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('payout_method', 20)->nullable()->after('status');
            $table->string('stripe_account_id')->nullable()->after('payout_method');
            $table->boolean('stripe_payouts_enabled')->default(false)->after('stripe_account_id');
            $table->string('paypal_email')->nullable()->after('stripe_payouts_enabled');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['vendor_id', 'status']);
        });
    }

    


    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['vendor_id', 'status']);
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['payout_method', 'stripe_account_id', 'stripe_payouts_enabled', 'paypal_email']);
        });
    }
};
