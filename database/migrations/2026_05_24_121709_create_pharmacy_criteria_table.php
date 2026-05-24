<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apotek_id')->constrained('apothekes')->onDelete('cascade');
            $table->foreignId('criteria_id')->constrained('criterias')->onDelete('cascade');
            $table->double('nilai');
            $table->timestamps();

            $table->unique(['apotek_id', 'criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_criteria');
    }
};