<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['host_id', 'title'])]
class Quiz extends Model
{
    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function session(): HasOne
    {
        return $this->hasOne(QuizSession::class);
    }
}
