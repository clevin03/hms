@extends('layouts.app')
@section('content')
<div class="container" style="max-width:600px">
    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <form method="POST" action="{{ route('departments.store') }}" class="input-group mb-3">
        @csrf
        <input name="name" class="form-control" placeholder="New department">
        <button class="btn btn-primary">Add</button>
    </form>

    @foreach ($departments as $d)
        <form method="POST" action="{{ route('departments.update', $d) }}" class="input-group mb-2">
            @csrf @method('PUT')
            <input name="name" value="{{ $d->name }}" class="form-control">
            <button class="btn btn-outline-secondary">Save</button>
        </form>
    @endforeach
</div>
@endsection