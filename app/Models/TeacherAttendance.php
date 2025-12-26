<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'attendance_date',
        'status',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'attendance_date' => 'date',
    ];
    

    public function teacher()
    {
        return $this->belongsTo(TeacherDetail::class, 'teacher_id');
    }
}
