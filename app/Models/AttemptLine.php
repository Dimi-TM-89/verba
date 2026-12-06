<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One word of a finished quiz (Vinyl Shop equivalent: Orderline).
 * Holds a copy of the word + the pupil's answers + correct or not.
 */
#[Fillable([
    'attempt_id', 'word_id',
    'latin', 'middle_column', 'answer_middle', 'middle_ok',
    'gender', 'answer_gender', 'gender_ok',
    'dutch', 'answer_dutch', 'dutch_ok',
])]
class AttemptLine extends Model
{
    /** @return BelongsTo<Attempt, $this> */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    /**
     * word_id can be NULL (word deleted later): the copied text in this line is still there
     *
     * @return BelongsTo<Word, $this>
     */
    public function word(): BelongsTo
    {
        return $this->belongsTo(Word::class);
    }

    protected function casts(): array
    {
        return [
            'middle_ok' => 'boolean',
            'gender_ok' => 'boolean',
            'dutch_ok' => 'boolean',
        ];
    }
}
