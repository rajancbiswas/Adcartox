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
        Schema::create('right_hero_slider', function (Blueprint $table) {
            $table->id();
            $table->string('right_hero_name')->nullable();
            $table->string('right_hero_slug')->nullable();
            $table->string('right_hero_image')->nullable();
            $table->string('right_hero_link')->nullable();
            $table->integer('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('right_hero_slider');
    }
};
