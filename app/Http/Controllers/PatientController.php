<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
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
        return view('patients.form', ['patient' => new Patient]);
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

    public function show(Patient $patient)
    {
        $patient->load(['medicalRecords' => fn($q) => $q->latest(), 'medicalRecords.doctor.user', 'medicalRecords.prescriptions.medicine']);
        return view('patients.show', ['patient'=> $patient, 'medicines' =>Medicine::orderBy('name')->get()]);
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q'));
        if(strlen($term)<2) return response()->json([]);

        return response()->json(
            Patient::where(fn($q)=> $q->where('name', 'like', "%{$term}%"))
                ->orderBy('name')->limit(10)->get(['id', 'name', 'phone'])
        );
    }
}