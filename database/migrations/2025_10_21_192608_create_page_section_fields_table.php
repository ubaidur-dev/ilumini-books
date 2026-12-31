<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    


    public function up(): void
    {
        Schema::create('page_section_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_section_id')->constrained()->onDelete('cascade'); 
            $table->string('field_name'); 
            $table->string('field_type'); 
            $table->text('default_value')->nullable(); 
            $table->timestamps();
        });
    }

    


    public function down(): void
    {
        Schema::dropIfExists('page_section_fields');
    }
};
