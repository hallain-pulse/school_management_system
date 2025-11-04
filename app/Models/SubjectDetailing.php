<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectDetailing extends Model
{
    use HasFactory;

    protected $table = 'subjects_detailings';

    protected $fillable = [  
        'class_id',
        'teacher_id',
        'subject_name',
        'department_id',
        'category',
    ];

    /**
     * Relationships
     */

    // Each subject belongs to one class
    public function classDetail()
    {
       // return $this->belongsTo(ClassDetailing::class, 'class_id');
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    // Each subject is taught by one teacher
    public function teacher()
    {
        return $this->belongsTo(TeacherDetail::class, 'teacher_id');
    }

    public function department()
{
    return $this->belongsTo(Department::class, 'department_id');
}

   
}
