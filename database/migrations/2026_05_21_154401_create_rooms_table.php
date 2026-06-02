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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type');
            $table->decimal('price', 15, 2);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->integer('capacity')->default(2);
            $table->string('bed_type')->default('Double Bed');
            $table->string('view')->nullable();
            $table->string('size')->nullable();
            $table->json('amenities')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
