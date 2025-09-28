<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperStudentChoice
 */
class StudentChoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'program_id',
        'choice_rank',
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
