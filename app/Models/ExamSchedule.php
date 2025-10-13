<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperExamSchedule
 */
class ExamSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_date',
        'exam_time',
        'capacity',
        'location',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class);
    }
    // Relation to pivot table
    public function studentsExamSchedules()
    {
        return $this->hasMany(StudentExamSchedule::class, 'schedule_id');
    }
    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
