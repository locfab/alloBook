<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 0 = not rated yet, 1..5 = rating
            $table->unsignedSmallInteger('mark')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marks');
    }
};
