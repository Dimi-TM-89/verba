<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Course: "Database migrations" (Vinyl Shop: orders table).
 * One quiz that a pupil finished = one attempt (filled in Part 2 of the course: checkout/orders).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            // restrictOnDelete(): a user with quiz results can NOT be deleted (the teacher deactivates him/her)
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('type', 10)->default('practice');        // practice | daily
            $table->unsignedSmallInteger('score')->default(0);      // number of correct fields
            $table->unsignedSmallInteger('total')->default(0);      // number of fields asked
            $table->unsignedInteger('xp')->default(0);              // experience points earned
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempts');
    }
};
