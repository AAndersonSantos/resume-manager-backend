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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_data_user_id')->constrained('personal_data')->onDelete('cascade');
            $table->string('enterprise');
            $table->string('role');
            $table->string('city')->nullable();
            $table->string('start_date', 4)->nullable();
            $table->string('start_month')->nullable();
            $table->string('end_date', 4)->nullable();
            $table->string('end_month')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
