<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    //
    public function store(Request $request, Patient $patient)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $data = $request->validate([
            'diagnosis' => 'required',
            'treatment' => 'nullable',
            'prescription.*medicine_id' => 'nullable|exists:medicines,id',
            'prescription.*.quantity' => 'nullable|required_with:prescription.*.medicine_id|integer|min:1',
            'prescription.*.dosage' => 'nullable|required_with:prescription.*.medicine_id|max:100',
        ]);

        DB::transaction(function() use($data, $patient, $doctor){
            $record = $patient->medicalRecords()->create([
                'doctor_id' => $doctor->id,
                'diagnosis' => $data['diagnosis'],
                'treatment' => $data['treatment'] ?? null,
            ]);
            foreach($data['prescription']??[] as $line){
                if(!empty($line['medicine_id'])) $record->prescription()->create($line);
            }
        });

        return back()->with('status', 'Record saved');
    }
}
