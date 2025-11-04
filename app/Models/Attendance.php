<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'date',
        'status',
        'fine_amount',
    ];

    public function student()
    {
        return $this->belongsTo(StudentAdmission::class, 'student_id');
    }

    public function classDetail()
    {
        return $this->belongsTo(ClassDetailing::class, 'class_id');
    }
}
