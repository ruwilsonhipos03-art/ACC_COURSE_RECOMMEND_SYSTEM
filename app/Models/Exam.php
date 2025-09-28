<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperExam
 */
class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_schedule_id',
        'exam_type',
        'program_id',
        'instructor_id',
    ];
    public function examSchedule()
    {
        return $this->belongsTo(ExamSchedule::class);
    }
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }
}
