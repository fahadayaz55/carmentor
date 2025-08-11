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
        Schema::table('users', function (Blueprint $table) {
        // For users (car owners)
        $table->string('car_make')->nullable();
        $table->string('car_model')->nullable();
        $table->year('car_year')->nullable();
        
        // For mentors
        $table->string('expertise')->nullable();
        $table->integer('years_experience')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
