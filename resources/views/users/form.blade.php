@extends('layouts.app')
@section('content')
<div class="container" style="max-width:600px">
    <h4>{{ $user->exists ? 'Edit user' : 'Add user' }}</h4>
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        @foreach (['name' => 'Name', 'username' => 'Username', 'email' => 'Email'] as $field => $label)
            <label class="form-label">{{ $label }}</label>
            <input name="{{ $field }}" value="{{ old($field, $user->$field) }}" class="form-control mb-3">
        @endforeach

        <label class="form-label">Role</label>
        <select name="role_id" class="form-select mb-3">
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>{{ $role->name }}</option>
            @endforeach
        </select>

        <label class="form-label">Password {{ $user->exists ? '(leave blank to keep)' : '' }}</label>
        <input type="password" name="password" class="form-control mb-3" autocomplete="new-password">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-control mb-3">

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection