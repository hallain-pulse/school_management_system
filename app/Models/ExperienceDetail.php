<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExperienceDetail extends Model
{
    use HasFactory;

    protected $table = 'experience_details';
    
    protected $fillable = [
        'teacher_id',
        'organizations',
        'titles',
        'academic_from_dates',
        'academic_to_dates',
        'certificates',

    ];

    public function teacher()
    {
        return $this->belongsTo(TeacherDetail::class, 'teacher_id');
    }
}

