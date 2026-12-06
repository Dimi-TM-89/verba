<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Course: "Database migrations" (Vinyl Shop: genres table).
 * A caput is a chapter of the Latin book; every word belongs to one caput.
 * The table is called "capita" (the Latin plural of caput). Laravel would guess "caputs",
 * so the Caput model uses #[Table('capita')] (course: "Eloquent models: part 1" > naming conventions).
 * There is no cover column: the cover file name is derived from the number (covers/caput-1.jpg),
 * just like the Vinyl Shop derives a record cover from its mb_id.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capita', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('number')->unique();       // Caput 1, 2, 3, ...
            $table->string('title')->collation('nocase')->nullable(); // optional subtitle of the chapter
            $table->boolean('active')->default(true);               // inactive capita are hidden for pupils
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capita');
    }
};
