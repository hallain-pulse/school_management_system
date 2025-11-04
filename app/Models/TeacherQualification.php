<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherQualification extends Model
{
    use HasFactory;

    protected $table = 'teacher_qualifications';
    
    protected $fillable = [
        'teacher_id',
        'degree_id',
        'academic_from_dates',
        'academic_to_dates',
        'institutions',
        'major_subjects',
        'grades',
    ];

    public function teacher()
    {
        return $this->belongsTo(TeacherDetail::class, 'teacher_id');
    }

    public function degree()
    {
        return $this->belongsTo(Degree::class, 'degree_id');
    }
}
