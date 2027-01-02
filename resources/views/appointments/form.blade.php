@extends('layouts.app')
@section('content')
<div class="container" style="max-width:600px">
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ $appointment->exists ? route('appointments.update', $appointment) : route('appointments.store') }}">
        @csrf
        @if ($appointment->exists) @method('PUT') @endif

        <label class="form-label">Patient</label>
        <select name="patient_id" class="form-select mb-3">
            @foreach ($patients as $p)
                <option value="{{ $p->id }}" @selected(old('patient_id', $appointment->patient_id) == $p->id)>{{ $p->name }} ({{ $p->phone }})</option>
            @endforeach
        </select>

        <label class="form-label">Department</label>
        <select id="department" class="form-select mb-3">
            <option value="">Select department</option>
            @foreach ($departments as $dep)
                <option value="{{ $dep->id }}">{{ $dep->name }}</option>
            @endforeach
        </select>

        <label class="form-label">Doctor</label>
        <select name="doctor_id" id="doctor" class="form-select mb-3">
            <option value="">Select doctor</option>
            @foreach ($doctors as $d)
                <option value="{{ $d->id }}" data-department="{{ $d->department_id }}"
                    @selected(old('doctor_id', $appointment->doctor_id) == $d->id)>
                    {{ $d->user->name }} ({{ $d->schedules->pluck('day')->join(', ') ?: 'no schedule' }})
                </option>
            @endforeach
        </select>
        <script>
            const department = document.getElementById('department');
            const doctor = document.getElementById('doctor');

            function filterDoctors() {
                for (const option of doctor.options) {
                    if (!option.value) continue;
                    const show = option.dataset.department === department.value;
                    option.hidden = option.disabled = !show;
                    if (!show && option.selected) doctor.value = '';
                }
            }

            // keep the department when editing or after an error
            department.value = doctor.selectedOptions[0]?.dataset.department ?? '';
            department.addEventListener('change', filterDoctors);
            filterDoctors();
        </script>

        <label class="form-label">Date and time</label>
        <input type="datetime-local" name="scheduled_at" step="1800" class="form-control mb-3"
               value="{{ old('scheduled_at', $appointment->scheduled_at?->format('Y-m-d\TH:i')) }}">

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection