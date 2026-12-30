<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Appointment, Patient};

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isDoctor = $user->role->name === 'Doctor';

        $query = Appointment::with(['patient', 'doctor.user'])
            ->whereDate('scheduled_at', today())
            ->when($isDoctor, fn ($q) => $q->where('doctor_id', $user->doctor?->id ?? 0));

        return view('home', [
            'isDoctor' => $isDoctor,
            'appointments' => (clone $query)->orderBy('scheduled_at')->get(),
            'waiting' => (clone $query)->where('status', 'Booked')->count(),
            'completed' => (clone $query)->where('status', 'Completed')->count(),
            'patients' => Patient::count(),
        ]);
    }
}
