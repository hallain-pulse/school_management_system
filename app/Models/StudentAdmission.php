<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class StudentAdmission extends Model
{
   
    use HasFactory;

    protected $table = 'student_admission_details';

    protected $fillable = [
        'student_firstName',
        'student_lastName',
        'student_email',
        'student_dob',
        'student_gender',
        'class_id',
        'student_postal_address',
        'student_postal_code',
        'student_district',
        'student_province',
        'profile_image',
        'certificate',
        'parent_first_name',
        'parent_last_name',
        'cnic',
        'parents_alive',
        'relationship',
        'guardian_first_name',
        'guardian_last_name',
        'guardian_relation_detail',
        'guardian_cnic',
        'parent_contact',
        'parent_email',
        'terms',
        'status',
        'reasonOfRejection',
        'classSection',
    ];

    protected $casts = [
        'student_dob' => 'date',
        'parents_alive' => 'boolean',
        'terms' => 'boolean',
    ]; //

    public function classDetail()
    {
        return $this->belongsTo(ClassDetailing::class, 'class_id');
    }


    // for auth
    public function user()
{
    return $this->belongsTo(User::class);
}

public function attendances()
{
    return $this->hasMany(Attendance::class, 'student_id');
}
public function schoolClass()
{
    return $this->belongsTo(SchoolClass::class, 'class_id');
}


}
