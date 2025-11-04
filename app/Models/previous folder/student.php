<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    public $timestamps = false;
    protected $guarded = [];

public function contact(){
    return $this->hasOne(Contact::class);
   }
}
