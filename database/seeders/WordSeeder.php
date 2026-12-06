<?php

namespace Database\Seeders;

use App\Models\Caput;
use App\Models\Word;
use Illuminate\Database\Seeder;

/**
 * Course: "Database seeders" (Vinyl Shop: RecordSeeder).
 *
 * The words come from the "Latijn woordenquiz" (the quiz Verba is built on).
 * Every caput has its own text file in database/seeders/words, one word per line:
 *     latin | middle column | gender (m/v/o) | dutch | type | example (optional)
 *     amicus|amīcī|m|de vriend|zn
 * Adding a caput = adding a file caput-4.txt (and the number in the CaputSeeder).
 */
class WordSeeder extends Seeder
{
    // The short types of the quiz file -> our part_of_speech values (see Word::PARTS_OF_SPEECH)
    private const TYPES = [
        'zn' => 'noun',
        'ww' => 'verb',
        'bn' => 'adjective',
        'vnw' => 'pronoun',
        'tw' => 'numeral',
        'ov' => 'invariable',
        'fam' => 'family',
    ];

    // Dutch gender letters of the book -> our gender codes (see Word::GENDERS)
    private const GENDERS = [
        'm' => 'm',
        'v' => 'f',
        'o' => 'n',
    ];

    public function run(): void
    {
        foreach (Caput::all() as $caput) {
            $file = database_path("seeders/words/caput-{$caput->number}.txt");
            if (! file_exists($file)) {
                continue;
            }

            // file(): read the file into an array of lines (course: PHP 8 > arrays/functions)
            // (?: [] = when file() fails and returns false, loop over an empty array instead)
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                // explode() splits a line on "|"; array_pad() fills missing columns with ''
                [$latin, $middle, $gender, $dutch, $type] = array_pad(array_map('trim', explode('|', $line)), 5, '');

                Word::updateOrCreate(
                    // find: the same word of the same type in the same caput
                    ['caput_id' => $caput->id, 'latin' => $latin, 'part_of_speech' => self::TYPES[$type]],
                    // data to save
                    [
                        'middle_column' => $middle ?: null,
                        'gender' => self::GENDERS[$gender] ?? null,
                        'dutch' => $dutch,
                    ]
                );
            }
        }
    }
}
