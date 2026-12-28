<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Department, Doctor, User};
use PhpParser\Comment\Doc;

class DoctorController extends Controller
{
    //
    public function index()
    {
        $doctors = Doctor::with(['user','department'])->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return $this->form(new Doctor);
    }

    public function edit(Doctor $doctor)
    {
        return $this->form($doctor);
    }

    public function store(Request $request)
    {
        Doctor::create($this->check($request, new Doctor));
        return redirect()->route('doctors.index')->with('status', 'User created');
    }

    public function update(Request $request, Doctor $doctor)
    {
        $doctor->update($this->check($request, $doctor));
        return redirect()->route('doctors.index')->with('status', 'Doctor updated');
    }

    private function form(Doctor $doctor)
    {
        return view('doctors.form',[
            'doctor' => $doctor,
            'users' => User::whereRelation('role', 'name', 'Doctor')->where(fn($q)=> $q->whereDoesntHave('doctor')->orWhere('id',$doctor->user_id))->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function check(Request $request, Doctor $doctor): array
    {
        return $request->validate([
            'user_id' => 'required|exists:users,id|unique:doctors,user_id,' . $doctor->id,
            'department_id' => 'required|exists:departments,id',
            'specialization' => 'required|max:100',
        ]);
    }
}
