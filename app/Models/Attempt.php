<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One finished quiz of a pupil (Vinyl Shop equivalent: Order).
 * Filled in Part 2 of the course (checkout -> quiz).
 */
#[Fillable(['user_id', 'type', 'score', 'total', 'xp'])]
class Attempt extends Model
{
    /**
     * An attempt belongs to one user.
     * (The @return line with <User, $this> is only for PHPStan/Larastan, the static code check in CI.)
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    /**
     * An attempt has many lines (one per word)
     *
     * @return HasMany<AttemptLine, $this>
     */
    public function lines(): HasMany
    {
        return $this->hasMany(AttemptLine::class);
    }
}
