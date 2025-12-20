<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_type',
        'exam_schedule_id',
        'program_id',
        'image_path',
        'debug_file_path',
        'detected_answers',
    ];

    // ✅ No computed or appended attributes
    protected $hidden = []; // optional, but keeps output clean

    protected $casts = [
        'detected_answers' => 'array',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function examSchedule()
    {
        return $this->belongsTo(ExamSchedule::class);
    }
}
