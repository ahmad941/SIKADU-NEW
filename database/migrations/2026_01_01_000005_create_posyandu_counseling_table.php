<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posyandu_counseling', function (Blueprint $table) {
            $table->foreignId('posyandu_visit_id')->constrained('posyandu_visits')->cascadeOnDelete();
            $table->foreignId('counseling_master_id')->constrained('counseling_masters')->cascadeOnDelete();

            $table->primary(['posyandu_visit_id', 'counseling_master_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posyandu_counseling');
    }
};
