@extends('layouts.app')
@section('content')
<div class="container">
    <h4 class="mb-3">{{ $isDoctor ? 'Doctor dashboard' : 'Dashboard' }}</h4>

    <div class="row g-3 mb-4">
        @php
            $cards = ["Today's appointments" => $appointments->count(), 'Waiting' => $waiting, 'Completed' => $completed];
            if (!$isDoctor) $cards['Total patients'] = $patients;
        @endphp
        @foreach ($cards as $label => $value)
            <div class="col-6 col-lg-3">
                <div class="card card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-3">{{ $value }}</div>
                </div>
            </div>
        @endforeach
    </div>

    @if (in_array(auth()->user()->role->name, ['Admin', 'Receptionist', 'Doctor']))
        <h5>Today's schedule</h5>
        <table class="table table-striped bg-white">
            <thead><tr><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($appointments as $a)
                <tr>
                    <td>{{ $a->scheduled_at->format('h:i A') }}</td>
                    <td>
                        @if (in_array(auth()->user()->role->name, ['Admin', 'Doctor']))
                            <a href="{{ route('patients.show', $a->patient) }}">{{ $a->patient->name }}</a>
                        @else
                            {{ $a->patient->name }}
                        @endif
                    </td>
                    <td>{{ $a->doctor->user->name }}</td>
                    <td>{{ $a->status }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No appointments today.</td></tr>
            @endforelse
            </tbody>
        </table>
    @endif
</div>
@endsection