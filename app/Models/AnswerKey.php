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
        'exam_subject_id',
        'question_number',
        'correct_answer',
    ];

    public function examSubject()
    {
        return $this->belongsTo(ExamSubject::class);
    }
}
