<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperInterview
 */
class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'program_id',
        'interview_schedule',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
