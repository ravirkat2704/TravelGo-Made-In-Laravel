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
    Schema::create('packages', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('location');
        $table->integer('price');
        $table->integer('duration'); // days
        $table->text('description')->nullable();

        // images (2 images for carousel)
        $table->string('image1')->nullable();
        $table->string('image2')->nullable();

        $table->timestamps();
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
