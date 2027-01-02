<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Appointment, Doctor,Patient};
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;
use App\Models\Department;

class AppointmentController extends Controller
{
    //
    public function index(Request $request)
    {
        $user = $request->user();
        $appointments = Appointment::with(['patient', 'doctor.user'])
            ->when($user->role->name=== 'Doctor',
            fn($q)=>$q->where('doctor_id', $user->doctor?->id?? 0))->latest('scheduled_at')->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        return $this->form(new Appointment);
    }

    private function form(Appointment $appointment)
    {
        return view('appointments.form', [
            'appointment' => $appointment,
            //'patients' => Patient::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'doctors' => Doctor::with('user')->get(),
        ]);
    }

    public function edit(Appointment $appointment)
    {
        return $this->form($appointment);
    }

    public function store(Request $request)
    {
        Appointment::create($this->check($request, new Appointment));
        return redirect()->route('appointments.index')->with('status', 'Appointment booked');
    }

    public function update(Request $request, Appointment $appointment)
    {
        $appointment->update($this->check($request, $appointment));
        return redirect()->route('appointments.index')->with('status', 'Appointment rescheduled');
    }

    
    public function status(Request $request, Appointment $appointment)
    {
        $user = $request->user();
        abort_if($user->role->name === 'Doctor' && $appointment->doctor_id !== $user->doctor?->id, 403);
        abort_unless($appointment->status === 'Booked', 422);

        $appointment->update($request->validate(['status' => 'required|in:Completed,Cancelled']));
        return back()->with('status', 'Status updated');
    }

    private function check(Request $request, Appointment $appointment): array
    {
        return $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'scheduled_at' => ['bail','required', 'date', 'after:now',
                Rule::unique('appointments')
                    ->where('doctor_id', $request->doctor_id)
                    ->whereNot('status', 'Cancelled')
                    ->ignore($appointment->id)],
                function($attribute, $value, $fail) use($request){
                    $at = strtotime($value);
                    $slot = Doctor::find($request->doctor_id)?->schedules()->where('day', date('D', $at))->first();
                    $time = date('H:i', $at);

                    if(!$slot || $time < substr($slot->start_time, 0, 5) || $time >= substr($slot->end_time, 0, 5))
                    {
                        $fail('The doctor is not available at that day or time.');
                    }elseif(!in_array(date('i', $at), ['00', '30']))
                    {
                        $fail('Choose a time on the hour or half hour.');
                    }
                }
        ]);
    }
}
