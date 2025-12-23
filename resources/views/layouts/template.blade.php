<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Admin E-PASS</title>
    <link rel="shortcut icon" href="{{ asset('img/' . ($website->icon ?? 'favicon.ico')) }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('admin-assets/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin-assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fontawesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/daterangepicker.css') }}" rel="stylesheet">

    {{-- Script Libraries --}}
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- CUSTOM ADMIN THEME: Dark Navy & Neon Green --}}
    <style>
        :root {
            --navy-bg: #101426;       
            --navy-light: #1b213b;    
            --lime-accent: #8CC63F;   
            --green-dark: #2E7D32;    
            --body-bg: #f4f6f9;       
            --text-dark: #1f2937;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--body-bg); color: var(--text-dark); }
        h1, h2, h3, h4, h5, h6, .box-title { font-family: 'Outfit', sans-serif; font-weight: 700; color: var(--navy-bg); }

        #main-wrapper[data-layout=vertical][data-sidebartype=full] .topbar .navbar-collapse,
        #main-wrapper[data-layout=vertical][data-sidebartype=mini-sidebar] .topbar .navbar-collapse,
        .topbar .navbar-header, .left-sidebar { background: var(--navy-bg); }

        .topbar .navbar-header { border-right: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; padding-left: 15px; }

        .sidebar-nav ul .sidebar-item .sidebar-link { color: #a0aec0; font-weight: 500; transition: all 0.3s; border-left: 3px solid transparent; }
        .sidebar-nav ul .sidebar-item .sidebar-link:hover,
        .sidebar-nav ul .sidebar-item.selected>.sidebar-link { background-color: rgba(140, 198, 63, 0.15); color: var(--lime-accent); opacity: 1; border-left: 3px solid var(--lime-accent); }
        .sidebar-nav ul .sidebar-item .sidebar-link i { color: inherit; }

        /* Tables Modern */
        .table-responsive { border-radius: 10px; }
        .table { border-collapse: separate; border-spacing: 0 0; margin-bottom: 0; }
        .table thead th { background-color: var(--navy-bg); color: #fff; font-weight: 600; border: none; padding: 15px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
        .table thead th:first-child { border-top-left-radius: 10px; }
        .table thead th:last-child { border-top-right-radius: 10px; }
        .table tbody td { vertical-align: middle; padding: 12px 15px; border-bottom: 1px solid #e2e8f0; background: #fff; }
        .table tbody tr:hover td { background-color: #f0fdf4; }

        .btn-primary { background: linear-gradient(135deg, var(--lime-accent), var(--green-dark)); border: none; border-radius: 8px; box-shadow: 0 4px 10px rgba(140, 198, 63, 0.3); font-weight: 600; }
        .btn-primary:hover { background: linear-gradient(135deg, var(--green-dark), var(--lime-accent)); transform: translateY(-2px); }
        
        .white-box { border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); padding: 25px; border: none; }
        .page-wrapper { background: var(--body-bg); }
    </style>

    @yield('styles')
</head>

<body>
    <div class="preloader"><div class="lds-ripple"><div class="lds-pos"></div><div class="lds-pos"></div></div></div>

    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
        
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin6">
                    <a class="navbar-brand" href="{{ route('admin') }}">
                        <b class="logo-icon">
                            @if(!empty($website->logo))
                                <img src="{{ asset('img/' . $website->logo) }}" style="max-height: 55px;" />
                            @else
                                <span class="text-white fw-bold" style="font-family: 'Outfit'; font-size: 2rem;">E-<span style="color: var(--lime-accent)">PASS</span></span>
                            @endif
                        </b>
                    </a>
                    <a class="nav-toggler waves-effect waves-light text-white d-block d-md-none mt-2" href="javascript:void(0)"><i class="fas fa-bars"></i></a>
                </div>
                
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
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
                                <span class="text-white font-medium ms-2">{{ Auth::user()->name }}</span>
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
                        <li class="sidebar-item mb-2">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ url('/') }}" target="_blank" style="background: rgba(255,255,255,0.05);">
                                <i class="fas fa-external-link-alt text-warning"></i>
                                <span class="hide-menu text-white">Lihat Website</span>
                            </a>
                        </li>

                        <li class="sidebar-item pt-2 {{ Request::is('admin') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('admin') }}">
                                <i class="fas fa-home"></i><span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('admin/event*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('admin.event.index') }}">
                                <i class="fas fa-calendar-check"></i><span class="hide-menu">Event</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('admin/peserta*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('admin.peserta.index') }}">
                                <i class="fas fa-users"></i><span class="hide-menu">Peserta</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('admin/galeri*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('admin.galeri.index') }}">
                                <i class="fas fa-images"></i><span class="hide-menu">Banner / Slider</span>
                            </a>
                        </li>
                        <li class="sidebar-item {{ Request::is('admin/website*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('admin.website') }}">
                                <i class="fas fa-globe"></i><span class="hide-menu">Website</span>
                            </a>
                        </li>
                        <li class="sidebar-item mt-4">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-cog"></i><span class="hide-menu">Akun Saya</span>
                            </a>
                        </li>
                        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">@csrf</form>
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt text-danger"></i><span class="hide-menu">Logout</span>
                            </a>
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
                        <span class="text-muted small">Admin Panel / <span class="text-success fw-bold">{{ $active ?? '' }}</span></span>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
                    </div>
                @endif
                @yield('content')
            </div>

            <footer class="footer text-center">
                © {{ date('Y') }} {{ $website->nama ?? 'E-PASS' }}.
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

    {{-- ✅ SCRIPT SWEETALERT (VSCODE SAFE MODE) --}}
    
    {{-- 1. Pindahkan Data Blade ke Atribut HTML Tersembunyi --}}
    <div id="flash-data-admin" 
         data-error="{{ session('error') }}" 
         data-success="{{ session('success') }}" 
         style="display: none;">
    </div>

    <script>
        $(document).ready(function() {
            // Inisialisasi Plugin
            $('#dataTables').DataTable();
            $('.select2').select2();

            // Ambil Data Flash dari HTML Attributes
            const flashData = document.getElementById('flash-data-admin');
            let sessionError = flashData.getAttribute('data-error');
            let sessionSuccess = flashData.getAttribute('data-success');

            // Logika Notifikasi JS Murni
            if (sessionError) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: sessionError,
                    confirmButtonColor: '#101426'
                });
            }

            if (sessionSuccess) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: sessionSuccess,
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin hapus data ini?',
                text: "Tindakan ini tidak dapat dibatalkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#101426', 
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