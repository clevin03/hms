<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'HMS') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
<div class="d-md-flex">
    @auth
        @php
            // [label, route name, roles allowed]
            $links = [
                ['Dashboard', 'home', null],
                ['Users', 'users.index', ['Admin']],
                ['Departments', 'departments.index', ['Admin']],
                ['Doctors', 'doctors.index', ['Admin']],
                ['Patients', 'patients.index', ['Admin', 'Receptionist', 'Doctor']],
                ['Appointments', 'appointments.index', ['Admin', 'Receptionist', 'Doctor']],
                ['Billing', 'bills.index', ['Admin', 'Accountant']],
            ];
            $role = auth()->user()->role?->name;
        @endphp

        <nav class="d-md-none navbar bg-dark px-3 d-print-none" data-bs-theme="dark">
            <span class="navbar-brand">HMS</span>
            <button class="navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </nav>

        <div class="offcanvas-md offcanvas-start flex-shrink-0 d-print-none" id="sidebar"
             style="--bs-offcanvas-width: 240px">
            <div class="offcanvas-body p-0">
                <div class="bg-dark p-3 min-vh-100 w-100 d-flex flex-column"
                     data-bs-theme="dark" style="min-width: 240px">
                    <h5 class="text-white mb-4">HMS</h5>

                    <ul class="nav nav-pills flex-column mb-auto">
                        @foreach ($links as [$label, $route, $roles])
                            @if (Route::has($route) && (!$roles || in_array($role, $roles)))
                                <li class="nav-item">
                                    <a href="{{ route($route) }}"
                                       class="nav-link {{ request()->routeIs(Str::before($route, '.').'*') ? 'active' : 'text-white' }}">
                                        {{ $label }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>

                    <div class="text-white-50 small mb-2">{{ auth()->user()->name }} ({{ $role }})</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm w-100">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    <main class="flex-grow-1 py-4" style="min-width: 0">
        @yield('content')
    </main>
</div>
</body>
</html>