@extends('layouts.app')
@section('content')
<div class="container" style="max-width:600px">
    <h4>Schedule: {{ $doctor->user->name }}</h4>
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ route('schedules.update', $doctor) }}">
        @csrf @method('PUT')
        @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
            @php $s = $schedules->get($day); @endphp
            <div class="row g-2 mb-2 align-items-center">
                <label class="col-3"><input type="checkbox" name="days[{{ $day }}][on]" value="1" @checked($s)> {{ $day }}</label>
                <div class="col"><input type="time" name="days[{{ $day }}][start]" class="form-control" value="{{ substr($s->start_time ?? '09:00', 0, 5) }}"></div>
                <div class="col"><input type="time" name="days[{{ $day }}][end]" class="form-control" value="{{ substr($s->end_time ?? '17:00', 0, 5) }}"></div>
            </div>
        @endforeach
        <button class="btn btn-primary">Save schedule</button>
    </form>
</div>
@endsection