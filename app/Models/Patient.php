<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    //
    protected $fillable = ['name', 'dob', 'gender', 'phone', 'address'];
    protected $casts = ['dob' =>'date'];

    public function medicalRecords() { return $this->hasMany(MedicalRecord::class); }
}
