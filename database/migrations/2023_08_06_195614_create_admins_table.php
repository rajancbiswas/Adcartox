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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phone')->nullable();
            $table->string('password')->nullable();
            $table->string('avatar')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->integer('role_admin')->default(0)->nullable();
            $table->integer('category')->default(0)->nullable();
            $table->integer('product')->default(0)->nullable();
            $table->integer('offer')->default(0)->nullable();
            $table->integer('order')->default(0)->nullable();
            $table->integer('customer')->default(0)->nullable();
            $table->integer('ticket')->default(0)->nullable();
            $table->integer('admin_access')->default(0)->nullable();
            $table->integer('report')->default(0)->nullable();
            $table->integer('setting')->default(0)->nullable();
            $table->integer('userrole')->default(0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
