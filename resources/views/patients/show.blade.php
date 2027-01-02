@extends('layouts.app')
@section('content')
<div class="container">
    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <h4>{{ $patient->name }} <small class="text-muted">{{ $patient->dob->age }} yrs, {{ $patient->gender }}</small></h4>

    @if (auth()->user()->role->name === 'Doctor')
        <form method="POST" action="{{ route('records.store', $patient) }}" class="card card-body mb-4">
            @csrf
            <textarea name="diagnosis" class="form-control mb-2" placeholder="Diagnosis">{{ old('diagnosis') }}</textarea>
            <textarea name="treatment" class="form-control mb-2" placeholder="Treatment">{{ old('treatment') }}</textarea>
            @for ($i = 0; $i < 3; $i++)
                <div class="row g-2 mb-2">
                    <div class="col-md-5">
                        <select name="rx[{{ $i }}][medicine_id]" class="form-select">
                            <option value="">No medicine</option>
                            @foreach ($medicines as $m) <option value="{{ $m->id }}">{{ $m->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-2"><input type="number" min="1" name="rx[{{ $i }}][quantity]" class="form-control" placeholder="Qty"></div>
                    <div class="col-md-5"><input name="rx[{{ $i }}][dosage]" class="form-control" placeholder="Dosage"></div>
                </div>
            @endfor
            <button class="btn btn-primary">Save record</button>
        </form>
    @endif

    @forelse ($patient->medicalRecords as $r)
        <div class="card card-body mb-2">
            <strong>{{ $r->created_at->format('d M Y') }}, {{ $r->doctor->user->name }}</strong>
            <div>Diagnosis: {{ $r->diagnosis }}</div>
            <div>Treatment: {{ $r->treatment }}</div>
            @foreach ($r->prescriptions as $prescription)
                <div class="small">{{ $prescription->medicine->name }} × {{ $prescription->quantity }}, {{ $prescription->dosage }}</div>
            @endforeach
        </div>
    @empty
        <p>No records yet.</p>
    @endforelse
</div>
@endsection