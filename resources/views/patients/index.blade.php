@extends('layouts.app')
@section('content')
<div class="container">
    @if (session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

    <div class="d-flex gap-2 mb-3">
        <form class="flex-grow-1">
            <input name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="Search name or phone, then press Enter">
        </form>
        <a href="{{ route('patients.create') }}" class="btn btn-primary">Add patient</a>
    </div>

    <table class="table table-striped">
        <thead><tr><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th><th></th></tr></thead>
        <tbody>
        @forelse ($patients as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->dob->age }}</td>
                <td>{{ $p->gender }}</td>
                <td>{{ $p->phone }}</td>
                <td><a href="{{ route('patients.edit', $p) }}" class="btn btn-secondary btn-sm" role="button">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="5">No patients found.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $patients->links() }}
</div>
@endsection