@extends('layouts.app')
@section('content')
<div class="container">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Add user</a>
    <table class="table table-striped">
        <thead><tr><th>Name</th><th>Username</th><th>Role</th><th></th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->username }}</td>
                <td>{{ $u->role->name }}</td>
                <td><a href="{{ route('users.edit', $u) }}" class="btn btn-secondary btn-sm" role="button">Edit</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@endsection