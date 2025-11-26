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
        // 1. Create the primary table: Doctors
        Schema::create('doctors', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('name', 100);
            $table->string('specialization', 100);
            $table->string('phone', 20)->nullable();
            $table->string('email')->unique();
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};