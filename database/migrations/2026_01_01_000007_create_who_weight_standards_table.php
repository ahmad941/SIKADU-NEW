<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('who_weight_standards', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('month');
            $table->enum('gender', ['L', 'P']);
            $table->decimal('sd_min_3', 4, 2);
            $table->decimal('sd_min_2', 4, 2);
            $table->decimal('sd_min_1', 4, 2);
            $table->decimal('median', 4, 2);
            $table->decimal('sd_plus_1', 4, 2);
            $table->decimal('sd_plus_2', 4, 2);
            $table->decimal('sd_plus_3', 4, 2);

            $table->unique(['month', 'gender']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('who_weight_standards');
    }
};
