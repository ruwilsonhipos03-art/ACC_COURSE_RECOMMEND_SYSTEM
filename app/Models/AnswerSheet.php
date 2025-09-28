<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperAnswerSheet
 */
class AnswerSheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'exam_id',
        'filepath',
        'status',
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
