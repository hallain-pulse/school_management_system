<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Degree extends Model
{
    use HasFactory;

    // The table associated with the model (optional if following Laravel naming conventions)
    protected $table = 'degrees';

    // The attributes that are mass assignable
    protected $fillable = [
        'degrees',
        // 'teacher_id', // Uncomment if you add the foreign key
    ];

    // If a relationship with TeacherDetail (optional)
    
    // public function teacher()
    // {
    //     return $this->belongsTo(TeacherDetail::class, 'teacher_id');
    // }
    
    public function qualifications()
    {
        return $this->hasMany(TeacherQualification::class, 'degrees_id');
    }
    public function teachers()
    {
        return $this->belongsToMany(TeacherDetail::class, 'teacher_qualifications', 'degree_id', 'teacher_id');
    }
}
