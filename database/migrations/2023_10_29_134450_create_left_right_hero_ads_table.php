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
        Schema::create('left_right_hero_ads', function (Blueprint $table) {
            $table->id();
            $table->string('left_ads_name')->nullable();
            $table->string('left_ads_slug')->nullable();
            $table->string('left_ads_image')->nullable();
            $table->string('left_ads_link')->nullable();
            $table->string('right_ads_name')->nullable();
            $table->string('right_ads_slug')->nullable();
            $table->string('right_ads_image')->nullable();
            $table->string('right_ads_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('left_right_hero_ads');
    }
};
