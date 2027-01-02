@extends('layouts.app')
@section('content')
<div class="container">
    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
    <a href="{{ route('doctors.create') }}" class="btn btn-primary mb-3">Add doctor</a>
    <table class="table table-striped">
        <thead><tr><th>Name</th><th>Department</th><th>Specialization</th><th></th></tr></thead>
        <tbody>
        @foreach ($doctors as $doc)
            <tr>
                <td>{{ $doc->user->name }}</td>
                <td>{{ $doc->department->name }}</td>
                <td>{{ $doc->specialization }}</td>
                <td><a href="{{ route('doctors.edit', $doc) }}" class="btn btn-secondary btn-sm" role="button">Edit</a><a href="{{ route('schedules.edit', $doc) }}" class="ms-2 btn btn-secondary btn-sm" role="button">Schedule</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $doctors->links() }}
</div>
@endsection