<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperExamResult
 */
class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'exam_subject_id',
        'score',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function examSubject()
    {
        return $this->belongsTo(ExamSubject::class);
    }
}
