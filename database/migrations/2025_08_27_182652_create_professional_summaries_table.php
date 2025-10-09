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
        Schema::create('professional_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_data_user_id')->constrained('personal_data')->onDelete('cascade');
            $table->text('professional_summary')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professional_summaries');
    }
};
