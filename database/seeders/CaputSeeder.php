<?php

namespace Database\Seeders;

use App\Models\Caput;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Course: "Database seeders" (Vinyl Shop: GenreSeeder) + "Record covers".
 */
class CaputSeeder extends Seeder
{
    public function run(): void
    {
        // The capita of the book that are in database/seeders/words (caput-1.txt, caput-2.txt, ...).
        // Titles are optional: the teacher can fill them in later on the admin page.
        foreach ([1, 2, 3] as $number) {
            Caput::updateOrCreate(
                ['number' => $number],      // find by number
                ['active' => true]          // data to save
            );
        }

        /*
         * Covers (course: "Record covers"): images live in storage/app/public/covers and are
         * public thanks to the storage symlink (php artisan storage:link) at /storage/covers/...
         * storage/ is not in git, so we keep the original images in database/seeders/covers
         * and copy them to the public disk every time we seed.
         */
        foreach (File::files(database_path('seeders/covers')) as $file) {
            Storage::disk('public')->put('covers/'.$file->getFilename(), File::get($file->getPathname()));
        }
    }
}
