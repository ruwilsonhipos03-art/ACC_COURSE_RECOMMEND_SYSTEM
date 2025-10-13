<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_schedule_id',
        'exam_type',
        'program_id',
        'image_path',
        'debug_file_path',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
    public function examSchedule()
    {
        return $this->belongsTo(ExamSchedule::class, 'exam_schedule_id');
    }
}
