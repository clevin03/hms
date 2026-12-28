@extends('layouts.app')
@section('content')
<div class="container" style="max-width:600px">
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}">
        @csrf
        @if ($doctor->exists) @method('PUT') @endif

        <label class="form-label">Doctor account</label>
        <select name="user_id" class="form-select mb-3">
            @foreach ($users as $u)
                <option value="{{ $u->id }}" @selected(old('user_id', $doctor->user_id) == $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>

        <label class="form-label">Department</label>
        <select name="department_id" class="form-select mb-3">
            @foreach ($departments as $d)
                <option value="{{ $d->id }}" @selected(old('department_id', $doctor->department_id) == $d->id)>{{ $d->name }}</option>
            @endforeach
        </select>

        <label class="form-label">Specialization</label>
        <input name="specialization" value="{{ old('specialization', $doctor->specialization) }}" class="form-control mb-3">

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection