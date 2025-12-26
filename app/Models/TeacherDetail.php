<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SubjectDetailing;

class TeacherDetail extends Model
{

    protected $table = 'teachers_details';
    protected $fillable = [
        'user_id',
        'profile_image',
        'first_name',
        'last_name',
        'dob',
        'cnic',
        'email',
        'gender',
        'available_from',
        'skills',
        'subjects_you_can_teach',
        'degrees',
        'academic_from_dates',
        'academic_to_dates',
        'major_subjects',
        'institutions',
        'grades',
        'status',
        'reasonOfRejection',
        'classSection',
    ];

    protected $casts = [
        'dob' => 'date',
        'available_from' => 'date',

    'subjects_you_can_teach' => 'array',
    'degree_id' => 'array',
    'academic_from_dates' => 'array',
    'academic_to_dates' => 'array',
    'major_subjects' => 'array',
    'institutions' => 'array',
    'grades' => 'array',
    'organizations' => 'array',
    'titles' => 'array',
    'experience_from_dates' => 'array',
    'experience_to_dates' => 'array',
    'certificates' => 'array',
    ];

    // Relationship with subject_allocation table
    // public function subjectAllocations()
    // {
    //     return $this->hasMany(SubjectAllocation::class, 'teacher_id');
    // }
    /* 🔹 Convert comma-separated fields automatically */

    // Skills
    public function getSkillsAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
    public function setSkillsAttribute($value)
    {
        $this->attributes['skills'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    }

    // Subjects
    public function getSubjectsYouCanTeachAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
    public function setSubjectsYouCanTeachAttribute($value)
    {
        $this->attributes['subjects_you_can_teach'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    }

    // Degrees
    // public function getDegreesAttribute($value)
    // {
    //     return $value ? explode(',', $value) : [];
    // }
    // public function setDegreesAttribute($value)
    // {
    //     $this->attributes['degrees'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    // }

    // Academic From Dates
    public function getAcademicFromDatesAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
    public function setAcademicFromDatesAttribute($value)
    {
        $this->attributes['academic_from_dates'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    }

    // Academic To Dates
    public function getAcademicToDatesAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
    public function setAcademicToDatesAttribute($value)
    {
        $this->attributes['academic_to_dates'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    }

    // Major Subjects
    public function getMajorSubjectsAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
    public function setMajorSubjectsAttribute($value)
    {
        $this->attributes['major_subjects'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    }

    // Institutions
    public function getInstitutionsAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
    public function setInstitutionsAttribute($value)
    {
        $this->attributes['institutions'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    }

    // Grades
    public function getGradesAttribute($value)
    {
        return $value ? explode(',', $value) : [];
    }
    public function setGradesAttribute($value)
    {
        $this->attributes['grades'] = is_array($value) ? implode(',', $value) : ($value ?? null);
    }

//     // Organizations
//     public function getOrganizationsAttribute($value)
//     {
//         return $value ? explode(',', $value) : [];
//     }
//     public function setOrganizationsAttribute($value)
//     {
//         $this->attributes['organizations'] = is_array($value) ? implode(',', $value) : ($value ?? null);
//     }

//     // Titles
//     public function getTitlesAttribute($value)
//     {
//         return $value ? explode(',', $value) : [];
//     }
//     public function setTitlesAttribute($value)
//     {
//         $this->attributes['titles'] = is_array($value) ? implode(',', $value) : ($value ?? null);
//     }

//     // Certificates
//     public function getCertificatesAttribute($value)
//     {
//         return $value ? explode(',', $value) : [];
//     }
//     public function setCertificatesAttribute($value)
//     {
//         $this->attributes['certificates'] = is_array($value) ? implode(',', $value) : ($value ?? null);
//     }
//     // Experience From Dates
// public function getExperienceFromDatesAttribute($value)
// {
//     return $value ? explode(',', $value) : [];
// }

// public function setExperienceFromDatesAttribute($value)
// {
//     $this->attributes['experience_from_dates'] = is_array($value) ? implode(',', $value) : ($value ?? null);
// }

// // Experience To Dates
// public function getExperienceToDatesAttribute($value)
// {
//     return $value ? explode(',', $value) : [];
// }

// public function setExperienceToDatesAttribute($value)
// {
//     $this->attributes['experience_to_dates'] = is_array($value) ? implode(',', $value) : ($value ?? null);
// }

public function qualifications()
    {
        return $this->hasMany(TeacherQualification::class, 'teacher_id');
    }

    public function subjects()
    {
        return $this->hasMany(SubjectDetailing::class, 'teacher_id');
    }

    public function degrees()
{
    return $this->belongsToMany(Degree::class, 'teacher_qualifications', 'teacher_id', 'degree_id');
}

public function experiences()
{
    return $this->hasMany(ExperienceDetail::class, 'teacher_id');
}

// for auths

public function user()
{
    return $this->belongsTo(User::class);
}

// If I ever call $teacher->classes, go to the classes_detailings table and fetch all rows where teacher_id = this teacher’s id
public function classes()
{
    return $this->hasMany(ClassDetailing::class, 'teacher_id');
}

public function classDetail()
{
    return $this->belongsTo(SchoolClass::class, 'class_id'); 
    // or hasOne/hasMany depending on your DB
}
public function allocatedClasses()
{
    return $this->hasMany(ClassDetailing::class, 'teacher_id');
}

public function attendances()
{
    return $this->hasMany(TeacherAttendance::class, 'teacher_id');
}

}

