<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | BUKUTAMU.ID</title>
    <link rel="shortcut icon" href="{{ asset('img/' . ($website->icon ?? 'favicon.ico')) }}">
    
    {{-- FONT: Wedding Theme (Cormorant Garamond & Lato) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <link href="{{ asset('admin-assets/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin-assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fontawesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/daterangepicker.css') }}" rel="stylesheet">

    {{-- Sweet Alert & CKEditor --}}
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- CUSTOM ADMIN THEME: Wedding Elegant (Terracotta, Cream, Gold) --}}
   <style>
    :root {
        --primary-orange: #C2410C;      /* Terracotta */
        --primary-light: #EA580C;       /* Orange Terang */
        --bg-cream: #FFF7ED;            /* Cream Background */
        --text-dark: #431407;           /* Coklat Tua */
        --text-muted: #7C2D12;          /* Coklat Kemerahan */
        --sidebar-bg: #FFFFFF;          /* Sidebar Putih */
        --gold-accent: #D97706;         /* Gold Accent */
    }

    body {
        font-family: 'Lato', sans-serif;
        color: var(--text-dark);
        background-color: var(--bg-cream) !important;
    }

    /* Override Headings */
    h1, h2, h3, h4, h5, h6, .page-title, .logo-text {
        font-family: 'Cormorant Garamond', serif !important;
    }

    /* --- 1. NAVBAR & HEADER (TOPBAR) --- */
    .topbar {
        background: #FFFFFF !important;
        border-bottom: 1px solid rgba(194, 65, 12, 0.1);
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .topbar .navbar-header {
        background: #FFFFFF !important;
        border-right: 1px solid rgba(194, 65, 12, 0.1);
    }
    .topbar .navbar-collapse {
        background: #FFFFFF !important;
    }
    .navbar-nav .nav-link {
        color: var(--text-dark) !important;
    }
    /* Logo Styling */
    .navbar-brand span {
        color: var(--text-dark) !important;
    }
    .logo-accent {
        color: var(--primary-orange) !important;
        font-family: 'Great Vibes', cursive; /* Script Font */
        font-weight: normal;
    }

    /* --- 2. SIDEBAR (LEFT MENU) --- */
    .left-sidebar {
        background-color: var(--sidebar-bg) !important;
        border-right: 1px solid rgba(194, 65, 12, 0.1);
    }
    
    /* Menu Items */
    .sidebar-nav ul li a {
        color: var(--text-dark) !important;
        font-family: 'Lato', sans-serif;
        font-weight: 500;
        border-radius: 0 30px 30px 0; /* Rounded di kanan */
        margin-right: 10px;
        transition: all 0.3s ease;
    }
    
    .sidebar-nav ul li a i {
        color: var(--text-muted) !important;
        font-size: 1.1rem;
    }

    /* Hover State */
    .sidebar-nav ul li a:hover {
        background-color: #FFF7ED !important; /* Cream saat hover */
        color: var(--primary-orange) !important;
        padding-left: 20px; /* Efek geser */
    }
    .sidebar-nav ul li a:hover i {
        color: var(--primary-orange) !important;
    }

    /* Active State (Penting) */
    .sidebar-nav ul li a.active {
        background-color: var(--bg-cream) !important;
        color: var(--primary-orange) !important;
        font-weight: 700;
        border-left: 4px solid var(--primary-orange);
        box-shadow: 2px 2px 10px rgba(194, 65, 12, 0.05);
    }
    .sidebar-nav ul li a.active i {
        color: var(--primary-orange) !important;
    }

    /* --- 3. PAGE WRAPPER & CONTENT --- */
    .page-wrapper {
        background-color: var(--bg-cream) !important;
    }
    .page-breadcrumb {
        background-color: var(--bg-cream) !important;
    }
    .page-breadcrumb .page-title {
        color: var(--text-dark) !important;
        font-weight: 700;
        font-size: 1.8rem;
    }

    /* --- 4. TOMBOL & BADGE --- */
    .btn-primary, .bg-primary {
        background-color: var(--primary-orange) !important;
        border-color: var(--primary-orange) !important;
        font-family: 'Lato', sans-serif;
        letter-spacing: 0.5px;
    }
    .btn-primary:hover {
        background-color: var(--primary-light) !important;
        border-color: var(--primary-light) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(194, 65, 12, 0.2);
    }

    .btn-outline-primary {
        color: var(--primary-orange) !important;
        border-color: var(--primary-orange) !important;
    }
    .btn-outline-primary:hover {
        background-color: var(--primary-orange) !important;
        color: #fff !important;
    }
    
    .badge-danger {
        background-color: #EF4444 !important; /* Merah lembut */
    }

    /* --- 5. CARDS & TABLES --- */
    .card {
        border: none !important;
        border-radius: 15px !important;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03) !important;
        background: #FFFFFF !important;
    }
    .card-header {
        background-color: #FFFFFF !important;
        border-bottom: 1px solid #F3F4F6 !important;
    }
    
    /* Pagination */
    .page-item.active .page-link {
        background-color: var(--primary-orange) !important;
        border-color: var(--primary-orange) !important;
    }
    .page-link { color: var(--primary-orange) !important; }

    /* --- 6. FORM INPUT --- */
    .form-control {
        background-color: #FFFFFF !important;
        border: 1px solid #FED7AA !important; /* Border orange muda */
        color: var(--text-dark) !important;
    }
    .form-control:focus {
        border-color: var(--primary-orange) !important;
        box-shadow: 0 0 0 0.2rem rgba(194, 65, 12, 0.1) !important;
    }

    /* Scrollbar Cantik */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: var(--bg-cream); }
    ::-webkit-scrollbar-thumb { background: #FED7AA; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--primary-orange); }

    /* Divider */
    .sidebar-nav .border-bottom {
        border-bottom: 1px solid rgba(194, 65, 12, 0.1) !important;
    }
</style>
</head>

<body>
    <div class="preloader">
        <div class="lds-ripple"><div class="lds-pos"></div><div class="lds-pos"></div></div>
    </div>

    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
        
        <header class="topbar" data-navbarbg="skin6">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">
                <div class="navbar-header" data-logobg="skin6">
                    <a class="navbar-brand" href="{{ route('admin') }}">
                        <b class="logo-icon">
                            @if(!empty($website->logo))
                                <img src="{{ asset('img/' . $website->logo) }}" style="max-height: 50px;" />
                            @else
                                {{-- Logo Text Wedding Style --}}
                                <span class="logo-text fw-bold" style="font-size: 1.5rem;">
                                    BUKUTAMU<span class="logo-accent">.id</span>
                                </span>
                            @endif
                        </b>
                    </a>
                    <a class="nav-toggler waves-effect waves-light text-dark d-block d-md-none mt-2" href="javascript:void(0)"><i class="fas fa-bars"></i></a>
                </div>
                
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin6">
                    
                    {{-- SLOGAN --}}
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item d-none d-md-block ms-3">
                            <span class="nav-link" style="color: var(--text-muted) !important; font-family: 'Cormorant Garamond', serif; font-style: italic; font-size: 1.2rem;">
                                Create Moments, Create Memories
                            </span>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto d-flex align-items-center">
                        <li>
                            <a class="profile-pic" type="button">
                                <img class="img-circle" src="{{ asset('img/user.png') }}" width="40" height="40" style="border: 2px solid var(--primary-orange);">
                                <span class="ms-2 font-medium" style="color: var(--text-dark);">{{ $user->name }}</span>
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
                        <li class="sidebar-item pt-4">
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
                                    <span class="badge badge-danger ms-auto rounded-pill">{{ $pendingCount }}</span>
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
                                <i class="fas fa-home" style="color: var(--primary-orange) !important" aria-hidden="true"></i>
                                <span class="hide-menu fw-bold" style="color: var(--primary-orange)">Kembali ke Beranda</span>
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
                        <h4 class="page-title mb-0">{{ $title }}</h4>
                    </div>
                    <div class="col-6 text-end">
                        <span class="small" style="color: var(--text-muted)">Admin Panel / <span class="fw-bold" style="color: var(--primary-orange)">{{ $active }}</span></span>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                @if (session('error'))
                    <script>Swal.fire({icon: 'error', title: 'Oops...', text:"{{ session('error') }}", confirmButtonColor: '#C2410C'})</script>
                @endif
                @if (session('success'))
                    <script>Swal.fire({icon: 'success', title: 'Berhasil', text: "{{ session('success') }}", showConfirmButton: false, timer: 1500})</script>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" style="border-radius: 10px;">
                        <ul class="mb-0">@foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach</ul>
                    </div>
                @endif

                @yield('content')
            </div>

            <footer class="footer text-center" style="background: transparent; color: var(--text-muted);">
                © {{ date('Y') }} {{ $website->nama }}. Designed with <i class="fa fa-heart text-danger"></i> for Special Moments.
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
                confirmButtonColor: '#C2410C', /* Terracotta */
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