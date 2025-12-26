<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'school_classes';   // Table name
    protected $fillable = ['name'];        // Columns you can fill (only name here)

    // Relationship: one school class has many class details
    // public function classDetails()
    public function classDetailings()
    {
        return $this->hasMany(ClassDetailing::class, 'school_class_id');
    }
}
