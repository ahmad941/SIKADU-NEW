<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posyandu_visits', function (Blueprint $table) {
            $table->id();
            $table->string('period', 7)->index();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->decimal('height', 5, 2)->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->text('counseling_note')->nullable();
            $table->dateTime('visited_at');
            $table->timestamps();

            $table->unique(['period', 'client_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posyandu_visits');
    }
};
