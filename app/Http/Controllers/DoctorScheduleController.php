<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use Illuminate\Support\Facades\DB;

class DoctorScheduleController extends Controller
{
    //
    public function edit(Doctor $doctor)
    {
        return view('doctors.schedule', [
            'doctor' => $doctor,
            'schedules' => $doctor->schedules->keyBy('day'),
        ]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'days.*.on' => 'nullable',
            'days.*.start' => 'required_with:days.*.on|date_format:H:i',
            'days.*.end' => 'required_with:days.*.on|date_format:H:i|after:days.*.start',
        ]);
        DB::transaction(function() use($data, $doctor){
            $doctor->schedules()->delete();
            foreach($data['days']?? [] as $day=>$row){
                if(!empty($row['on']) && in_array($day, ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'])){
                    $doctor->schedules()->create(['day' => $day, 'start_time' => $row['start'], 'end_time' => $row['end']]);
                }
            }
        });
        return redirect()->route('doctors.index')->with('status', 'Schedule saved');
    }
}
