<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['quiz_id', 'code', 'status', 'current_question_id', 'revealed_option_id'])]
class QuizSession extends Model
{
    protected static function booted()
    {
        static::creating(function ($quizSession) {
            if(empty($quizSession->code)) {
                do {
                    $code = strtoupper(Str::random(6));
                } while(self::where('code', $code)->exists());
                $quizSession->code = $code;
            }
        });
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function currentQuestion(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'current_question_id');
    }
}
