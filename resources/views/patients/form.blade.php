@extends('layouts.app')
@section('content')
<div class="container" style="max-width:600px">
    <h4>{{ $patient->exists ? 'Edit patient' : 'New patient' }}</h4>
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <form method="POST" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
        @csrf
        @if ($patient->exists) @method('PUT') @endif

        <label class="form-label">Name</label>
        <input name="name" value="{{ old('name', $patient->name) }}" class="form-control mb-3">

        <label class="form-label">Date of birth</label>
        <input type="date" name="dob" value="{{ old('dob', $patient->dob?->format('Y-m-d')) }}" class="form-control mb-3">

        <label class="form-label">Gender</label>
        <select name="gender" class="form-select mb-3">
            @foreach (['Male', 'Female', 'Other'] as $g)
                <option @selected(old('gender', $patient->gender) === $g)>{{ $g }}</option>
            @endforeach
        </select>

        <label class="form-label">Phone</label>
        <input name="phone" value="{{ old('phone', $patient->phone) }}" class="form-control mb-3">

        <label class="form-label">Address</label>
        <input name="address" value="{{ old('address', $patient->address) }}" class="form-control mb-3">

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection