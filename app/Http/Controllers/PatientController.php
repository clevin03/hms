<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    //
    public function index(Request $request)
    {
        $patients = Patient::when($request->search, fn($q,$s)=>
            $q->where(fn ($w)=> $w->where('name', 'like', "%$s%")
                ->orWhere('phone', 'like', "%$s%")))->latest()->paginate(10)->withQueryString();
        
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.form', ['patients' => new Patient]);
    }

    public function edit(Patient $patient)
    {
        return view('patients.form', compact('patient'));
    }

    public function store(Request $request)
    {
        Patient::create($this->check($request));
        return redirect()->route('patients.index')->with('status', 'Patient Registered');
    }

    public function update(Request $request, Patient $patient)
    {
        $patient->update($this->check($request));
        return redirect()->route('patients.index')->with('status', 'Patient Updated');
    }

    private function check(Request $request): array
    {
        return $request->validate([
            'name' => 'required|max:100',
            'dob' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:Male,Female,Other',
            'phone' => 'required|max:15',
            'address' => 'nullable|max:255',
        ]);
    }
}
