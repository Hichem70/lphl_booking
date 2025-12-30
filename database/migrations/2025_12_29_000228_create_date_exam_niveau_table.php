<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('date_exam_niveau', function (Blueprint $table) {
            $table->id();
            $table->foreignId('date_exam_id')->constrained('dates_exams')->cascadeOnDelete();
            $table->foreignId('niveau_id')->constrained()->cascadeOnDelete();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('date_exam_niveau');
    }
};
