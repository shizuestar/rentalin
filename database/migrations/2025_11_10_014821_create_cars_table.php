<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('brand_id')->constrained('brands')->cascadeOnDelete();
            $table->string('car_code')->unique();
            $table->string('model');
            $table->string('color'); 
            $table->year('year');
            $table->enum('transamission', ['automatic', 'manual']);
            $table->string('plate_number')->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'rented', 'inactive']);
            $table->decimal('price', 10, 2);
            $table->string('image')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
