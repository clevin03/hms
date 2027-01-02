<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\FuncCall;

class MedicalRecord extends Model
{
    //
    protected $fillable = ['patient_id', 'doctor_id', 'diagnosis', 'treatment'];

    public function doctor(){return $this->belongsTo(Doctor::class);}
    public function prescriptions(){return $this->hasMany(Prescription::class);}
    public function prescription(){return $this->prescriptions();}
}
