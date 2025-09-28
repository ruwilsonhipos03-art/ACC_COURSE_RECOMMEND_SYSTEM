<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperExamSubject
 */
class ExamSubject extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'subject_id',
        'start_number',  // added
        'end_number',    // added
        'total_items',
    ];

    // ✅ Auto-generate total_items from start_number & end_number
    public static function boot()
    {
        parent::boot();

        static::saving(function ($subject) {
            if ($subject->start_number && $subject->end_number) {
                $subject->total_items = $subject->end_number - $subject->start_number + 1;
            }
        });
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
