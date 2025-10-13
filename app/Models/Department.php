<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperDepartment
 */
class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_name',
        'office_id',
    ];
    public function office()
    {
        return $this->belongsTo(Office::class);
    }
}
