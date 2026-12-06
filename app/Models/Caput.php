<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * A caput = a chapter of the Latin book (Vinyl Shop equivalent: Genre).
 *
 * Course: "Eloquent models: part 1 + 2"
 * - #[Table('capita')]: Laravel would look for the table "caputs" (English plural), so we
 *   tell Eloquent the real (Latin plural) table name.
 * - #[Fillable]: whitelist of columns that may be mass assigned with create()/update().
 *   We only use #[Fillable] in Verba (one mass assignment strategy for all models).
 * - #[Appends(['cover'])]: the computed "cover" attribute is added to toArray()/JSON
 *   (handy in the Livewire log).
 */
#[Table('capita')]
#[Fillable(['number', 'title', 'active'])]
#[Appends(['cover'])]
class Caput extends Model
{
    // One caput has many words (1:N). Eloquent derives the foreign key "caput_id" from the model name.
    public function words(): HasMany
    {
        return $this->hasMany(Word::class);
    }

    // Accessor (course: "Eloquent models: part 2" > cover).
    // No cover column in the database: the file name is derived from the number.
    // Falls back to covers/no-cover.png when the file does not exist on the public disk.
    protected function cover(): Attribute
    {
        return Attribute::get(function () {
            $file = "covers/caput-{$this->number}.jpg";

            return Storage::disk('public')->exists($file)
                ? Storage::disk('public')->url($file)
                : Storage::disk('public')->url('covers/no-cover.png');
        });
    }

    // Local query scope (course: "Eloquent models: part 2" > #[Scope]).
    // Usage: Caput::query()->active()->get()  -> only the capita that pupils may see
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('active', true);
    }

    // Attribute casting (course: "Eloquent models: part 1" > casts): 0/1 in SQLite -> false/true in PHP
    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }
}
