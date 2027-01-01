@extends('layouts.app')
@section('content')
<div class="container">
    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    @php $canBook = in_array(auth()->user()->role->name, ['Admin', 'Receptionist']); @endphp
    @if ($canBook) <a href="{{ route('appointments.create') }}" class="btn btn-primary mb-3">Book appointment</a> @endif

    <table class="table table-striped">
        <thead><tr><th>Date and time</th><th>Patient</th><th>Doctor</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($appointments as $a)
            <tr>
                <td>{{ $a->scheduled_at->format('d M Y, h:i A') }}</td>
                <td>
                    @if (in_array(auth()->user()->role->name, ['Admin', 'Doctor']))
                        <a href="{{ route('patients.show', $a->patient) }}">{{ $a->patient->name }}</a>
                    @else
                        {{ $a->patient->name }}
                    @endif
                </td>
                <td>{{ $a->doctor->user->name }}</td>
                <td>{{ $a->status }}</td>
                <td class="d-flex gap-2">
                    @if ($a->status === 'Booked')
                        @if ($canBook) <a href="{{ route('appointments.edit', $a) }}" class="btn btn-sm btn-outline-primary">Reschedule</a> @endif
                        @foreach (['Completed' => 'Complete', 'Cancelled' => 'Cancel'] as $value => $label)
                            <form method="POST" action="{{ route('appointments.status', $a) }}">
                                @csrf @method('PATCH')
                                <button name="status" value="{{ $value }}" class="btn btn-sm btn-outline-secondary">{{ $label }}</button>
                            </form>
                        @endforeach
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No appointments.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $appointments->links() }}
</div>
@endsection