<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->timestamps();
        });

        
        
        
        
        $orders = \DB::table('orders')->select('id', 'status', 'created_at')->get();
        foreach ($orders as $order) {
            \DB::table('order_status_histories')->insert([
                'order_id' => $order->id,
                'status' => $order->status,
                'created_at' => $order->created_at,
                'updated_at' => $order->created_at,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
