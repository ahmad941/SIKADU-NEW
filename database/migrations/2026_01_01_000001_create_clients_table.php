<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 18)->unique();
            $table->string('name', 64);
            $table->enum('gender', ['L', 'P']);
            $table->string('birth_place', 64);
            $table->date('birth_date');
            $table->string('father_name', 64);
            $table->string('mother_name', 64);
            $table->string('address', 255);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
