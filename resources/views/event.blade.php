@extends('layouts.main')
@section('content')
    <style>
        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .event-background {
            width: 100vw;
            height: 100vh;
            background: url('{{ asset('storage/' . $event->background) }}') center/cover no-repeat;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .event-content {
            position: relative;
            z-index: 1;
            width: 90%;
            max-width: 900px;
        }
    </style>

    <div class="event-background">
        <div class="overlay"></div>
        <div class="event-content">

            <!-- Header Event -->
            <div class="text-center mb-4 text-white">
                <img src="{{ asset('storage/' . $event->logo) }}" alt="{{ $event->nama }}" class="img-fluid mb-3"
                    style="max-height:120px; object-fit:contain;">
                <h2 class="fw-bold">{{ $event->nama }}</h2>
                <p class="mb-1">
                    <i class="fa fa-calendar me-2"></i>
                    {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d F Y') }}
                </p>
            </div>

            <!-- Deskripsi -->
            <div class="card border-0 shadow-sm mb-4 rounded-4 bg-dark text-white" style="opacity:0.85;">
                <div class="card-body">
                    <div>{!! $event->deskripsi !!}</div>
                </div>
            </div>

            <!-- Form Pendaftaran -->
            <div class="card border-0 shadow-sm rounded-4 bg-white text-dark">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Form Pendaftaran</h4>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @elseif (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ url('eventdaftar', $event->id) }}" method="POST">
                        @csrf

                        <!-- Input tanggal -->
                        {{-- <div class="mb-3">
                            <label for="tanggal" class="form-label fw-semibold">Tanggal Daftar</label>
                            <input type="date" name="tanggal" id="tanggal"
                                value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                                class="form-control @error('tanggal') is-invalid @enderror" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}

                        <!-- Field Dinamis -->
                        @foreach ($fields as $field)
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    {{ $field->label }}
                                    @if ($field->required)
                                        <span class="text-danger">*</span>
                                    @endif
                                </label>

                                @php
                                    $name = 'field_' . $field->id;
                                    $required = $field->required ? 'required' : '';
                                    $value = old($name);
                                @endphp

                                @if ($field->type == 'text')
                                    <input type="text" name="{{ $name }}" class="form-control"
                                        {{ $required }} value="{{ $value }}">
                                @elseif ($field->type == 'textarea')
                                    <textarea name="{{ $name }}" class="form-control" rows="3" {{ $required }}>{{ $value }}</textarea>
                                @elseif ($field->type == 'select')
                                    @php $options = explode(',', $field->options ?? ''); @endphp
                                    <select name="{{ $name }}" class="form-select" {{ $required }}>
                                        <option value="">Pilih...</option>
                                        @foreach ($options as $opt)
                                            <option value="{{ trim($opt) }}"
                                                {{ $value == trim($opt) ? 'selected' : '' }}>
                                                {{ trim($opt) }}
                                            </option>
                                        @endforeach
                                    </select>
                                @elseif ($field->type == 'radio')
                                    @php $options = explode(',', $field->options ?? ''); @endphp
                                    <div>
                                        @foreach ($options as $opt)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="{{ $name }}"
                                                    id="{{ $name . '_' . $loop->index }}" value="{{ trim($opt) }}"
                                                    {{ $value == trim($opt) ? 'checked' : '' }} {{ $required }}>
                                                <label class="form-check-label" for="{{ $name . '_' . $loop->index }}">
                                                    {{ trim($opt) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($field->type == 'checkbox')
                                    @php $options = explode(',', $field->options ?? ''); @endphp
                                    <div>
                                        @foreach ($options as $opt)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    name="{{ $name }}[]" value="{{ trim($opt) }}"
                                                    id="{{ $name . '_' . $loop->index }}"
                                                    {{ in_array(trim($opt), (array) old($name, [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="{{ $name . '_' . $loop->index }}">
                                                    {{ trim($opt) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($field->type == 'date')
                                    <input type="date" name="{{ $name }}" class="form-control"
                                        value="{{ $value }}" {{ $required }}>
                                @endif
                            </div>
                        @endforeach

                        <div class="text-end mt-4">
                            <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary fw-bold">
                                Kirim Pendaftaran
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
@endsection
