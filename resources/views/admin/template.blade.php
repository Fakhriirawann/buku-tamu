<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Admin E-PASS</title>
    <link rel="shortcut icon" href="{{ asset('img/' . $website->icon) }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('admin-assets/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin-assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fontawesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/daterangepicker.css') }}" rel="stylesheet">

    {{-- Sweet Alert & CKEditor --}}
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- CUSTOM ADMIN THEME: Dark Navy & Neon Green --}}
    <style>
        :root {
            --navy-bg: #101426;       /* Sidebar & Header */
            --navy-light: #1b213b;    /* Hover State */
            --lime-accent: #8CC63F;   /* Primary Action Color */
            --green-dark: #2E7D32;    /* Gradient Secondary */
            --body-bg: #f4f6f9;       /* Light Grey Background */
            --text-dark: #1f2937;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-dark);
        }

        h1, h2, h3, h4, h5, h6, .box-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            color: var(--navy-bg);
        }

        /* --- SIDEBAR & HEADER --- */
        #main-wrapper[data-layout=vertical][data-sidebartype=full] .topbar .navbar-collapse,
        #main-wrapper[data-layout=vertical][data-sidebartype=mini-sidebar] .topbar .navbar-collapse,
        .topbar .navbar-header, .left-sidebar {
            background: var(--navy-bg);
        }

        .topbar .navbar-header {
            border-right: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            padding-left: 15px; /* Sedikit padding agar logo tidak mepet */
        }

        /* Sidebar Menu */
        .sidebar-nav ul .sidebar-item .sidebar-link {
            color: #a0aec0;
            font-weight: 500;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .sidebar-nav ul .sidebar-item .sidebar-link:hover,
        .sidebar-nav ul .sidebar-item.selected>.sidebar-link {
            background-color: rgba(140, 198, 63, 0.15);
            color: var(--lime-accent);
            opacity: 1;
            border-left: 3px solid var(--lime-accent);
        }

        .sidebar-nav ul .sidebar-item .sidebar-link i {
            color: inherit; 
        }

        /* --- TABLES (MODERN STYLE) --- */
        .table-responsive {
            border-radius: 10px;
        }
        
        .table {
            border-collapse: separate; 
            border-spacing: 0 0; /* Rapatkan baris */
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--navy-bg);
            color: #fff;
            font-weight: 600;
            border: none;
            padding: 15px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        /* Rounded Header Corners */
        .table thead th:first-child { border-top-left-radius: 10px; }
        .table thead th:last-child { border-top-right-radius: 10px; }

        .table tbody tr {
            transition: 0.2s;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
            background: #fff;
        }

        .table tbody tr:hover td {
            background-color: #f0fdf4; /* Hijau sangat muda saat hover */
        }

        /* Pagination Styling */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--navy-bg) !important;
            color: white !important;
            border: 1px solid var(--navy-bg);
            border-radius: 5px;
        }

        /* --- BUTTONS --- */
        .btn-primary {
            background: linear-gradient(135deg, var(--lime-accent), var(--green-dark));
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(140, 198, 63, 0.3);
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--green-dark), var(--lime-accent));
            transform: translateY(-2px);
        }

        .btn-warning { background: #f59e0b; color: white; border: none; }
        .btn-danger { background: #ef4444; border: none; }
        .btn-success { background: #10b981; border: none; }

        /* --- FORMS & MODALS --- */
        .form-control:focus, .form-select:focus {
            border-color: var(--lime-accent);
            box-shadow: 0 0 0 0.25rem rgba(140, 198, 63, 0.25);
        }

        .modal-header {
            background: var(--navy-bg);
            color: white;
            border-bottom: none;
        }
        .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        .modal-content {
            border-radius: 15px;
            border: none;
            overflow: hidden;
        }

        /* --- LAYOUT --- */
        .page-wrapper { background: var(--body-bg); }
        .white-box {
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            padding: 25px;
            border: none;
        }
        /* CSS Tambahan untuk Logo Tengah */
        .navbar-header {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .navbar-brand {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%; /* Memastikan lebar penuh agar bisa ditengah */
        }
        .logo-icon img {
            max-height: 40px; /* Sesuaikan tinggi logo */
        }
    </style>

    @yield('styles')
</head>

<body>
    <div class="preloader">
        <div class="lds-ripple"><div class="lds-pos"></div><div class="lds-pos"></div></div>
    </div>

    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
        
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin6">
                    <a class="navbar-brand" href="{{ route('admin') }}">
                        <b class="logo-icon">
                            @if(!empty($website->logo))
                                {{-- LOGO DIPERBESAR --}}
                                <img src="{{ asset('img/' . $website->logo) }}" style="max-height: 55px;" />
                            @else
                                <span class="text-white fw-bold" style="font-family: 'Outfit'; font-size: 2rem;">E-<span style="color: var(--lime-accent)">PASS</span></span>
                            @endif
                        </b>
                    </a>
                    <a class="nav-toggler waves-effect waves-light text-white d-block d-md-none mt-2" href="javascript:void(0)"><i class="fas fa-bars"></i></a>
                </div>
                
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    
                    {{-- SLOGAN DITAMBAHKAN DI SINI --}}
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item d-none d-md-block ms-3">
                            <span class="nav-link text-white" style="font-family: 'Outfit'; font-weight: 500; letter-spacing: 1px; font-size: 1.1rem; opacity: 0.9;">
                                Smart Entry for Your Events
                            </span>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto d-flex align-items-center">
                        <li>
                            <a class="profile-pic" type="button">
                                <img class="img-circle" src="{{ asset('img/user.png') }}" width="40" height="40">
                                <span class="text-white font-medium ms-2">{{ $user->name }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

       <aside class="left-sidebar" data-sidebarbg="skin6">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="sidebar-item pt-2">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link {{ Request::is('admin') || Request::is('dashboard') ? 'active' : '' }}" 
                               href="{{ route('dashboard') }}" aria-expanded="false">
                                <i class="far fa-clock" aria-hidden="true"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link {{ Request::is('admin/event*') ? 'active' : '' }}" 
                               href="{{ route('admin.event.index') }}" aria-expanded="false">
                                <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                                <span class="hide-menu">Data Event</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link {{ Request::is('admin/pengajuan*') ? 'active' : '' }}" 
                               href="{{ route('admin.pengajuan.index') }}" aria-expanded="false">
                                <i class="fas fa-envelope-open-text" aria-hidden="true"></i>
                                <span class="hide-menu">Pengajuan Event</span>
                                <?php $pendingCount = \App\Models\PengajuanEvent::where('status', 'pending')->count(); ?>
                                @if($pendingCount > 0)
                                    <span class="badge bg-danger ms-auto">{{ $pendingCount }}</span>
                                @endif
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link {{ Request::is('admin/peserta*') ? 'active' : '' }}" 
                               href="{{ route('admin.peserta.index') }}" aria-expanded="false">
                                <i class="fas fa-users" aria-hidden="true"></i>
                                <span class="hide-menu">Data Peserta</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link {{ Request::is('admin/galeri*') ? 'active' : '' }}" 
                               href="{{ route('admin.galeri.index') }}" aria-expanded="false">
                                <i class="fas fa-images" aria-hidden="true"></i>
                                <span class="hide-menu">Galeri Banner</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link {{ Request::is('admin/website*') ? 'active' : '' }}" 
                               href="{{ route('admin.website') }}" aria-expanded="false">
                                <i class="fas fa-cogs" aria-hidden="true"></i>
                                <span class="hide-menu">Pengaturan Web</span>
                            </a>
                        </li>
                        
                        <li class="text-center p-20 upgrade-btn">
                             <div class="border-bottom"></div>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" 
                               href="{{ url('/') }}" target="_blank" aria-expanded="false">
                                <i class="fas fa-home text-info" aria-hidden="true"></i>
                                <span class="hide-menu fw-bold text-info">Kembali ke Beranda</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="sidebar-link waves-effect waves-dark sidebar-link" 
                                   href="{{ route('logout') }}" 
                                   onclick="event.preventDefault(); this.closest('form').submit();" 
                                   aria-expanded="false">
                                    <i class="fas fa-power-off text-danger" aria-hidden="true"></i>
                                    <span class="hide-menu text-danger">Logout</span>
                                </a>
                            </form>
                        </li>
                    </ul>
                </nav>
                </div>
            </aside>

        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h4 class="page-title mb-0" style="color: var(--navy-bg)">{{ $title }}</h4>
                    </div>
                    <div class="col-6 text-end">
                        <span class="text-muted small">Admin Panel / <span class="text-success fw-bold">{{ $active }}</span></span>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                @if (session('error'))
                    <script>Swal.fire({icon: 'error', title: 'Oops...', text:"{{ session('error') }}"})</script>
                @endif
                @if (session('success'))
                    <script>Swal.fire({icon: 'success', title: 'Berhasil', text: "{{ session('succes') }}", showConfirmButton: false, timer: 1500})</script>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
                    </div>
                @endif

                @yield('content')
            </div>

            <footer class="footer text-center">
                © {{ date('Y') }} {{ $website->nama }}. Built with <i class="fa fa-heart text-danger"></i> by E-PASS Team.
            </footer>
        </div>
    </div>

    <script src="{{ asset('admin-assets/plugins/bower_components/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('admin-assets/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('fontawesome/js/all.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('admin-assets/js/custom.js') }}"></script>
    <script src="{{ asset('js/dataTables.min.js') }}"></script>
    <script src="{{ asset('js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="{{ asset('js/moment.min.js') }}"></script>
    <script src="{{ asset('js/daterangepicker.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#dataTables').DataTable();
            $('.select2').select2();
        });
        
        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin hapus data ini?',
                text: "Tindakan ini tidak dapat dibatalkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#101426', /* Navy */
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>

    @yield('scripts')
</body>
</html>