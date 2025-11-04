<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassDetailing extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'classes_detailings';

    // Mass assignable fields
    protected $fillable = [
        'school_class_id',
        'class_strength',
        'teacher_id',
    ];

    /**
     * Relationship: each class is assigned to one teacher
     */
    public function teacher()
    {
        return $this->belongsTo(TeacherDetail::class, 'teacher_id');
    }

    // public function subjectss()
    // {
    //     return $this->hasMany(SubjectDistribution::class, 'class_id');
    // }

    // public function student() (21 Oct)
    // {
    //     return $this->hasMany(StudentAdmission::class, 'class_id');
    // }
    public function students()
{
    return $this->hasMany(StudentAdmission::class, 'class_id', 'id');
}


    public function subjects()
    {
        return $this->hasMany(SubjectDetailing::class, 'class_id');
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class, 'class_id');
}
public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

}
