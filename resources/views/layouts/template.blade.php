<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="{{ $website->keyword }}" name="keywords">
    <meta content="{{ $website->deskripsi }}" name="description">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/' . $website->icon) }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('home-assets') }}/lib/animate/animate.min.css" rel="stylesheet">
    <link href="{{ asset('home-assets') }}/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="{{ asset('home-assets') }}/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('home-assets') }}/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('home-assets') }}/css/style.css" rel="stylesheet">

    {{-- Sweet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .swal2-styled:focus {
            box-shadow: none !important;
            outline: none !important;
        }

        .swal2-popup:focus {
            outline: none !important;
            box-shadow: none !important;
        }
    </style>
</head>

<style type="text/css">
    .table-responsive::-webkit-scrollbar {
        display: none;
    }

    .map-container {
        position: relative;
        padding-bottom: 56.25%;
        /* Rasio 16:9 */
        height: 0;
        overflow: hidden;
    }

    .map-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .truncate {
        display: -webkit-box;
        --webkit-line-clamp: 7;
        /* jumlah baris */
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .produk-img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        object-position: center;
    }

    .carousel-img {
        width: 100%;
        height: 300px;
        object-fit: cover;
    }

    @media (min-width: 992px) {
        .carousel-img {
            height: 700px;
        }
    }
</style>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid bg-light d-none d-lg-block">
        <div class="row align-items-center top-bar">
            <div class="col-lg-3 col-md-12 text-center text-lg-start">
                <a href="{{ url('/') }}" class="navbar-brand m-0 p-0">
                    <h1 class="text-primary m-0">{{ $website->nama }}</h1>
                </a>
            </div>
            <div class="col-lg-9 col-md-12 text-end">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <i class="fa fa-map-marker-alt text-primary me-2"></i>
                    <p class="m-0">{{ $website->alamat }}</p>
                </div>
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <i class="far fa-envelope-open text-primary me-2"></i>
                    <p class="m-0">{{ $website->email }}</p>
                </div>
                {{-- <div class="h-100 d-inline-flex align-items-center">
                    <a class="btn btn-sm-square mx-1" href="{!! $website->facebook !!}" target="_blank">
                        <img src="{{ asset('img/fb.png') }}" alt="Facebook" height="25">
                    </a>
                    <a class="btn btn-sm-square mx-1" href="{!! $website->instagram !!}" target="_blank">
                        <img src="{{ asset('img/ig.webp') }}" alt="Instagram" height="25">
                    </a>
                    <a class="btn btn-sm-square mx-1" href="{!! $website->shopee !!}" target="_blank">
                        <img src="{{ asset('img/shopee.png') }}" alt="Shopee" height="25">
                    </a>
                    <a class="btn btn-sm-square mx-1" href="{!! $website->tokped !!}" target="_blank">
                        <img src="{{ asset('img/tokopedia.png') }}" alt="Tokopedia" height="25">
                    </a>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid nav-bar bg-light">
        <nav class="navbar navbar-expand-lg navbar-light bg-white p-3 py-lg-0 px-lg-4">
            <a href="" class="navbar-brand d-flex align-items-center m-0 p-0 d-lg-none">
                <h1 class="text-primary m-0">{{ $website->nama }}</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav me-auto">
                    <a href="{{ url('/') }}"
                        class="nav-item nav-link {{ $active == 'home' ? 'active' : '' }}">Home</a>
                    <a href="{{ url('/tentang') }}"
                        class="nav-item nav-link {{ $active == 'tentang' ? 'active' : '' }}">Tentang</a>
                    <a href="{{ url('/produk') }}"
                        class="nav-item nav-link {{ $active == 'katalog' ? 'active' : '' }}">Katalog</a>
                    <a href="{{ url('/kontak') }}"
                        class="nav-item nav-link {{ $active == 'kontak' ? 'active' : '' }}">Kontak</a>
                </div>
                <div class="mt-4 mt-lg-0 me-lg-n4 py-3 px-4 bg-primary d-flex align-items-center">
                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center bg-white"
                        style="width: 45px; height: 45px;">
                        <i class="fa fa-phone-alt text-primary"></i>
                    </div>
                    <div class="ms-3">
                        <p class="mb-1 text-white">Contact Us</p>
                        <h5 class="m-0 text-secondary">{{ $website->telepon }}</h5>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                showConfirmButton: true,
            });
        </script>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                showConfirmButton: true,
            });
        </script>
    @endif


    @yield('content')



    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Alamat</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>{{ $website->alamat }}</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>{{ $website->telepon }}</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>{{ $website->email }}</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href="{!! $website->facebook !!}" target="_blank">
                            <img src="{{ asset('img/fb.png') }}" alt="Facebook" height="25">
                        </a>
                        <a class="btn btn-outline-light btn-social" href="{!! $website->instagram !!}" target="_blank">
                            <img src="{{ asset('img/ig.webp') }}" alt="Instagram" height="25">
                        </a>
                        <a class="btn btn-outline-light btn-social" href="{!! $website->shopee !!}" target="_blank">
                            <img src="{{ asset('img/shopee.png') }}" alt="Shopee" height="25">
                        </a>
                        <a class="btn btn-outline-light btn-social" href="{!! $website->tokped !!}" target="_blank">
                            <img src="{{ asset('img/tokopedia.png') }}" alt="Tokopedia" height="25">
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Jam Buka</h4>
                    <span>{!! $website->jambuka !!}</span>
                </div>
                <div class="col-lg-6 col-md-12">
                    <h4 class="text-light mb-4">Maps</h4>
                    <div class="map-container">{!! $website->gmaps !!}</div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="{{ url('/') }}">{{ $website->nama }}</a>, All
                        Right Reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-0 back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/wow/wow.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/easing/easing.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/waypoints/waypoints.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/counterup/counterup.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/tempusdominus/js/moment.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="{{ asset('home-assets') }}/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('home-assets') }}/js/main.js"></script>

    @yield('scripts')


</body>

</html>
