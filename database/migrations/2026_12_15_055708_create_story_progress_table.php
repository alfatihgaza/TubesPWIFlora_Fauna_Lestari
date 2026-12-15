<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('story_progresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('story_slug');          // Contoh: harimau-sumatera, badak-jawa
            $table->string('story_title');         // Contoh: Harimau Sumatera
            $table->boolean('is_completed')->default(true);
            $table->integer('quiz_score')->default(0);       // Total poin kuis (misal 0 - 100)
            $table->integer('correct_answers')->default(0);  // Jumlah soal terjawab benar
            $table->integer('total_questions')->default(0);  // Total soal kuis
            $table->timestamps();

            // Satu user hanya punya 1 rekor per spesies (di-update jika skor baru lebih tinggi)
            $table->unique(['user_id', 'story_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('story_progresses');
    }
};