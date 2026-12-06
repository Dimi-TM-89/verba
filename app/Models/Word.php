<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * A Latin word with its Dutch translation (Vinyl Shop equivalent: Record).
 *
 * Course: "Eloquent models: part 1 + 2"
 *
 * The @property lines describe the database columns for the IDE and for PHPStan (static code check in CI).
 *
 * @property int $id
 * @property int $caput_id
 * @property string $latin
 * @property string $latin_plain
 * @property string|null $middle_column
 * @property string|null $gender
 * @property string $part_of_speech
 * @property string $dutch
 * @property-read int|null $caput_number
 * @property-read string $part_of_speech_label
 */
#[Fillable(['caput_id', 'latin', 'middle_column', 'gender', 'part_of_speech', 'dutch'])]
#[Hidden(['caput'])] // hide the raw relation in toArray()/JSON ...
#[Appends(['caput_number', 'part_of_speech_label'])] // ... and show these computed attributes instead
class Word extends Model
{
    /*
     * Allowed values for part_of_speech (stored in English, shown in Dutch).
     * A class constant instead of an extra lookup table: keeps the number of tables low.
     * Usage: Word::PARTS_OF_SPEECH['noun'] -> 'Zelfstandig naamwoord'
     */
    public const PARTS_OF_SPEECH = [
        'noun' => 'Zelfstandig naamwoord',
        'verb' => 'Werkwoord',
        'adjective' => 'Bijvoeglijk naamwoord',
        'pronoun' => 'Voornaamwoord',
        'numeral' => 'Telwoord',
        'invariable' => 'Onveranderlijk woord',
        'family' => 'Woordfamilie',
    ];

    // Allowed genders (only for nouns): stored as m/f/n, shown as the Dutch m./v./o. of the book
    public const GENDERS = [
        'm' => 'mannelijk',
        'f' => 'vrouwelijk',
        'n' => 'onzijdig',
    ];

    // Always eager load the caput (only the columns we need) to avoid the N+1 problem
    // (course: "Eloquent models: part 2" > move the with('genre') to the model)
    protected $with = ['caput:id,number,title,active'];

    // One word belongs to one caput (inverse of Caput::words()).
    // withDefault(): an empty Caput instead of null, so $word->caput->number never crashes.
    /** @return BelongsTo<Caput, $this> */
    public function caput(): BelongsTo
    {
        return $this->belongsTo(Caput::class)->withDefault();
    }

    // Appended attribute: $word->caput_number instead of $word->caput->number
    /** @return Attribute<int|null, never> */
    protected function caputNumber(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->caput->number);
    }

    // Appended attribute: the Dutch label of the part of speech ('verb' -> 'Werkwoord')
    /** @return Attribute<string, never> */
    protected function partOfSpeechLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::PARTS_OF_SPEECH[$this->part_of_speech] ?? $this->part_of_speech);
    }

    /*
     * Mutator (course: "Eloquent models: part 2" > accessors and mutators).
     * Whenever "latin" is set, we also fill "latin_plain": the same word without the length marks
     * (vīnum -> vinum). That way a pupil who types "vinum" in the search box still finds "vīnum".
     * Returning an array from set() fills several columns at once. (Str::ascii() is a Laravel string helper.)
     */
    /** @return Attribute<never, array<string, string>> */
    protected function latin(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => [
                'latin' => trim($value),
                'latin_plain' => Str::lower(Str::ascii(trim($value))),
            ],
        );
    }

    // Mutator: always store the gender in lowercase, and an empty string as NULL
    /** @return Attribute<never, string|null> */
    protected function gender(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value ? mb_strtolower($value) : null,
        );
    }

    /*
     * Local scope (course: "Shop: filter section" > searchTitleOrArtist).
     * Searches the Latin word (with and without length marks) OR the Dutch translation.
     * The where(function ...) groups the OR-conditions between brackets, so they don't
     * interfere with the other filters of the query: WHERE caput_id = 1 AND (latin LIKE ... OR dutch LIKE ...)
     */
    /** @param Builder<Word> $query */
    #[Scope]
    protected function searchLatinOrDutch(Builder $query, string $search = ''): void
    {
        if (empty($search)) {
            return;
        }

        $searchTerm = "%{$search}%";
        $query->where(function (Builder $query) use ($searchTerm) {
            $query->where('latin', 'like', $searchTerm)
                ->orWhere('latin_plain', 'like', $searchTerm)
                ->orWhere('dutch', 'like', $searchTerm);
        });
    }

    // Local scope: only words of capita that are active (= visible for pupils).
    // whereHas() = "has a related caput that matches this condition"
    /** @param Builder<Word> $query */
    #[Scope]
    protected function inActiveCaput(Builder $query): void
    {
        $query->whereHas('caput', fn (Builder $query) => $query->where('active', true));
    }
}
