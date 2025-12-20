<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperStudent
 */
class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_number',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function examSchedules()
    {
        return $this->hasMany(StudentExamSchedule::class);
    }
    public function answerSheets()
    {
        return $this->hasMany(AnswerSheet::class);
    }
}
