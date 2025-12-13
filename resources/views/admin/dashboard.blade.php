@extends('admin.template')
@section('content')
    <h1>Selamat datang, {{ $user->name }}</h1>

    <div class="row justify-content-center">

        <!-- Total Event -->
        <div class="col-lg-4 col-md-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">Event</h3>
                <ul class="list-inline two-part d-flex align-items-center mb-0">
                    <li>
                        <i class="fas fa-calendar-alt text-primary fa-2x"></i>
                    </li>
                    <li class="ms-auto">
                        <span class="counter text-primary">{{ $totalEvent }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Total Peserta -->
        <div class="col-lg-4 col-md-12">
            <div class="white-box analytics-info">
                <h3 class="box-title">Peserta</h3>
                <ul class="list-inline two-part d-flex align-items-center mb-0">
                    <li>
                        <i class="fas fa-user-check text-success fa-2x"></i>
                    </li>
                    <li class="ms-auto">
                        <span class="counter text-success">{{ $totalPeserta }}</span>
                    </li>
                </ul>
            </div>
        </div>

    </div>
@endsection
