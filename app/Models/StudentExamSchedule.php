<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentExamSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'schedule_id',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function schedule()
    {
        return $this->belongsTo(ExamSchedule::class, 'schedule_id');
    }
}
