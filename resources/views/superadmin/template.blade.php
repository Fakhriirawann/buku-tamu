<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Superadmin E-PASS</title>
    <link rel="shortcut icon" href="{{ asset('img/' . ($website->icon ?? 'favicon.ico')) }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('admin-assets/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin-assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fontawesome/css/all.min.css') }}" rel="stylesheet">
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --navy-bg: #101426; 
            --lime-accent: #8CC63F; 
            --green-dark: #2E7D32;
            --body-bg: #f4f6f9;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--body-bg); }
        h1, h2, h3, h4, h5, h6, .box-title { font-family: 'Outfit', sans-serif; font-weight: 700; color: var(--navy-bg); }
        
        .topbar .navbar-header, .left-sidebar, .topbar .navbar-collapse { background: var(--navy-bg); }
        .topbar .navbar-header { border-right: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; padding-left: 15px; }
        
        /* Sidebar */
        .sidebar-link { color: #a0aec0 !important; font-weight: 500; transition: 0.3s; border-left: 3px solid transparent; }
        .sidebar-link:hover, .sidebar-item.selected .sidebar-link { background: rgba(140, 198, 63, 0.15); color: var(--lime-accent) !important; border-left: 3px solid var(--lime-accent); }
        .sidebar-link i { color: inherit !important; }

        /* Tables */
        .table thead th { background-color: var(--navy-bg); color: white; border: none; padding: 15px; text-transform: uppercase; font-size: 0.85rem; }
        .table thead th:first-child { border-top-left-radius: 10px; }
        .table thead th:last-child { border-top-right-radius: 10px; }
        .table tbody td { padding: 12px 15px; vertical-align: middle; border-bottom: 1px solid #e2e8f0; }
        .table tbody tr:hover td { background-color: #f0fdf4; }

        /* General UI */
        .white-box { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.03); padding: 25px; }
        .btn-primary { background: linear-gradient(135deg, var(--lime-accent), var(--green-dark)); border: none; border-radius: 8px; font-weight: 600; }
        .modal-header { background: var(--navy-bg); color: white; }
        .form-control:focus { border-color: var(--lime-accent); box-shadow: 0 0 0 0.25rem rgba(140, 198, 63, 0.25); }
    </style>
    @yield('styles')
</head>

<body>
    <div class="preloader"><div class="lds-ripple"><div class="lds-pos"></div><div class="lds-pos"></div></div></div>
    
    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full" data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin6">
                    <a class="navbar-brand" href="{{ route('superadmin') }}">
                        <b class="logo-icon">
                            @if(!empty($website->logo)) 
                                {{-- Logo Diperbesar --}}
                                <img src="{{ asset('img/' . $website->logo) }}" style="max-height: 55px;" />
                            @else 
                                <span class="text-white fw-bold ps-2" style="font-family: 'Outfit'; font-size: 2rem;">E-<span style="color: var(--lime-accent)">PASS</span></span> 
                            @endif
                        </b>
                    </a>
                    <a class="nav-toggler waves-effect waves-light text-white d-block d-md-none mt-2" href="javascript:void(0)"><i class="fas fa-bars"></i></a>
                </div>
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    
                    {{-- Slogan Superadmin --}}
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item d-none d-md-block ms-3">
                            <span class="nav-link text-white" style="font-family: 'Outfit'; font-weight: 500; letter-spacing: 1px; font-size: 1.1rem; opacity: 0.9;">
                                Smart Entry for Your Events
                            </span>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto d-flex align-items-center">
                        <li><a class="profile-pic"><img src="{{ asset('img/user.png') }}" width="36" class="img-circle"><span class="text-white font-medium ms-2">{{ $user->name }}</span></a></li>
                    </ul>
                </div>
            </nav>
        </header>

        <aside class="left-sidebar" data-sidebarbg="skin6">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="sidebar-item pt-2 {{ Request::is('superadmin') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('superadmin') }}"><i class="fas fa-home"></i><span class="hide-menu">Dashboard</span></a>
                        </li>
                        <li class="sidebar-item {{ Request::is('superadmin/kategori*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('superadmin.kategori.index') }}"><i class="fas fa-tags"></i><span class="hide-menu">Kategori</span></a>
                        </li>
                        <li class="sidebar-item {{ Request::is('superadmin/produk*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('superadmin.produk.index') }}"><i class="fas fa-box-open"></i><span class="hide-menu">Produk</span></a>
                        </li>
                        <li class="sidebar-item {{ Request::is('superadmin/order*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('superadmin.order.index') }}"><i class="fas fa-shopping-cart"></i><span class="hide-menu">Transaksi</span></a>
                        </li>
                        <li class="sidebar-item {{ Request::is('superadmin/galeri*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('superadmin.galeri.index') }}"><i class="fas fa-images"></i><span class="hide-menu">Galeri</span></a>
                        </li>
                        <li class="sidebar-item {{ Request::is('superadmin/website*') ? 'selected' : '' }}">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('superadmin.website') }}"><i class="fas fa-globe"></i><span class="hide-menu">Website</span></a>
                        </li>
                        <li class="sidebar-item mt-3">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('profile.edit') }}"><i class="fas fa-user-circle"></i><span class="hide-menu">Akun</span></a>
                        </li>
                        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">@csrf</form>
                        <li class="sidebar-item"><a class="sidebar-link waves-effect waves-dark text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-power-off text-danger"></i><span class="hide-menu">Logout</span></a></li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row align-items-center">
                    <div class="col-6"><h4 class="page-title mb-0">{{ $title }}</h4></div>
                    <div class="col-6 text-end"><span class="text-muted">Superadmin / {{ $active }}</span></div>
                </div>
            </div>
            <div class="container-fluid">
                @yield('content')
            </div>
            <footer class="footer text-center">© {{ date('Y') }} {{ $website->nama ?? 'BUKUTAMU.ID' }}</footer>
        </div>
    </div>

    <script src="{{ asset('admin-assets/plugins/bower_components/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('admin-assets/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('fontawesome/js/all.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('admin-assets/js/custom.js') }}"></script>
    <script src="{{ asset('js/dataTables.min.js') }}"></script>
    <script src="{{ asset('js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        $(document).ready(function() { $('#dataTables').DataTable(); });
        function confirmDelete(id) {
            Swal.fire({ title: 'Hapus?', text: "Data hilang permanen!", icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya' }).then((r) => { if (r.isConfirmed) document.getElementById('delete-form-' + id).submit(); });
        }
    </script>
    @yield('scripts')
</body>
</html>