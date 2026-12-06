<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Course: "Database migrations" (Vinyl Shop: records table).
 * One caput has many words (1:N, the relation the minimum requirements ask for).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            // foreignId('caput_id')->constrained('capita'): a foreign key to capita.id.
            // We pass the table name because Laravel would derive "caputs" from "caput_id".
            // NO cascade (unlike the Vinyl Shop records): the database refuses to delete a caput
            // that still has words ("restrict"), the teacher deactivates the caput instead.
            $table->foreignId('caput_id')->constrained('capita');
            $table->string('latin')->collation('nocase');           // amīcus (with length marks)
            $table->string('latin_plain')->collation('nocase');     // amicus (without length marks, for searching)
            $table->string('middle_column')->nullable();            // amīcī | ~a, ~um | bijwoord | ...
            $table->char('gender', 1)->nullable();                  // m / f / n, only for nouns
            $table->string('part_of_speech', 20);                   // noun, verb, adjective, ... (see Word::PARTS_OF_SPEECH)
            $table->string('dutch');                                // de vriend (meanings separated by ;)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};
