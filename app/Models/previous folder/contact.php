<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class contact extends Model
{
    public $timestamps = false;
    protected $fillable =[
        'phone_no',
        'address',
        'city',
        'students_id'
    ];

    public function student(){
        return $this->belongsTo(Student::class,'student_id');
       }
}
