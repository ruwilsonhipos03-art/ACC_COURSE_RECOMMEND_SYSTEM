<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperAnswerKey
 */
class AnswerKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'question_number',
        'correct_answer',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
