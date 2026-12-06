<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Course: "Database migrations" (Vinyl Shop: orderlines table).
 * One line per word in a quiz. Like an orderline copies artist/title, an attempt line COPIES
 * the word (latin, middle column, gender, dutch) at the moment of the quiz. So the results stay
 * correct even when the teacher later edits or deletes the word.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempt_lines', function (Blueprint $table) {
            $table->id();
            // deleting an attempt also deletes its lines
            $table->foreignId('attempt_id')->constrained()->cascadeOnDelete();
            // deleting a word keeps the line, word_id simply becomes NULL
            $table->foreignId('word_id')->nullable()->constrained()->nullOnDelete();
            // snapshot of the word + the pupil's answer + correct or not, per field
            $table->string('latin');
            $table->string('middle_column')->nullable();
            $table->string('answer_middle')->nullable();
            $table->boolean('middle_ok')->nullable();
            $table->char('gender', 1)->nullable();
            $table->char('answer_gender', 1)->nullable();
            $table->boolean('gender_ok')->nullable();
            $table->string('dutch');
            $table->string('answer_dutch')->nullable();
            $table->boolean('dutch_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempt_lines');
    }
};
