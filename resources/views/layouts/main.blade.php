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
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Red+Rose:wght@600;700&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/css/intlTelInput.css" />

    <style>
        .back-to-top,
        .whatsapp-float {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transition: all 0.4s ease;
        }

        .back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .whatsapp-float {
            position: fixed;
            bottom: 90px;
            right: 20px;
            z-index: 999;
            color: white;
            background-color: #25D366;
            border: none;
        }

        .whatsapp-float:hover {
            background-color: #1ebd5a;
            transform: scale(1.05);
        }

        .iti {
            width: 100%;
        }
    </style>

    @yield('styles')
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

    @if (!Request::is('event/*'))
        <!-- Topbar Start -->
        <div class="container-fluid py-2 d-none d-lg-flex">
            <div class="container">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="me-3"><i class="fa fa-map-marker-alt me-2"></i>{{ $website->alamat }}</small>
                        {{-- <small class="me-3"><i class="fa fa-clock me-2"></i>Mon-Sat 09am-5pm, Sun Closed</small> --}}
                    </div>
                    {{-- <nav class="breadcrumb mb-0">
                    <a class="breadcrumb-item small text-body" href="#">Career</a>
                    <a class="breadcrumb-item small text-body" href="#">Support</a>
                    <a class="breadcrumb-item small text-body" href="#">Terms</a>
                    <a class="breadcrumb-item small text-body" href="#">FAQs</a>
                </nav> --}}
                </div>
            </div>
        </div>
        <!-- Topbar End -->


        <!-- Brand Start -->
        <div class="container-fluid bg-primary text-white pt-4 pb-5 d-none d-lg-flex">
            <div class="container pb-2">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex">
                        <i class="bi bi-telephone-inbound fs-2"></i>
                        <div class="ms-3">
                            <h5 class="text-white mb-0">Call Now</h5>
                            <span>{{ $website->telepon }}</span>
                        </div>
                    </div>
                    <a href="index.html" class="h1 text-white mb-0">{{ $website->nama }}</a>
                    <div class="d-flex">
                        <i class="bi bi-envelope fs-2"></i>
                        <div class="ms-3">
                            <h5 class="text-white mb-0">Mail Now</h5>
                            <span>{{ $website->email }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Brand End -->


        <!-- Navbar Start -->
        <div class="container-fluid sticky-top">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light bg-white py-lg-0 px-lg-3">
                    <a href="/" class="navbar-brand d-lg-none">
                        <h1 class="text-primary m-0">
                            <img src="{{ asset('img/logo.png') }}" height="25px" alt="">
                        </h1>
                    </a>
                    <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav">
                            <a href="/"
                                class="nav-item nav-link {{ $active == 'home' ? 'active' : '' }}">Home</a>
                        </div>
                        <div class="ms-auto d-none d-lg-flex">
                            <a class="btn btn-sm-square btn-primary ms-2" href=""><i
                                    class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-sm-square btn-primary ms-2" href=""><i
                                    class="fab fa-twitter"></i></a>
                            <a class="btn btn-sm-square btn-primary ms-2" href=""><i
                                    class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-sm-square btn-primary ms-2" href=""><i
                                    class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->
    @endif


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

    @if (!Request::is('event/*'))
        <!-- Footer Start -->
        <div class="container-fluid footer position-relative bg-dark text-white-50 py-5 wow fadeIn"
            data-wow-delay="0.1s">
            <div class="container">
                <div class="row g-5 py-5">
                    <div class="col-lg-6 pe-lg-5">
                        <a href="index.html" class="navbar-brand">
                            <h1 class="h1 text-primary mb-0">{{ $website->nama }}</span></h1>
                        </a>
                        <p class="fs-5 mb-4">{{ $website->deskripsi }}</p>
                        <p><i class="fa fa-map-marker-alt me-2"></i>{{ $website->alamat }}</p>
                        <p><i class="fa fa-phone-alt me-2"></i>{{ $website->telepon }}</p>
                        <p><i class="fa fa-envelope me-2"></i>{{ $website->email }}</p>
                        <div class="d-flex mt-4">
                            <a class="btn btn-lg-square btn-primary me-2" href="{{ $website->instagram }}"><i
                                    class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

        <!-- Copyright Start -->
        <div class="container-fluid copyright bg-dark text-white-50 py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; <a href="#">{{ $website->nama }}</a>. All Rights Reserved.</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->
    @endif

    <a href="https://wa.me/6281234567890" target="_blank"
        class="btn btn-success btn-lg btn-lg-square rounded-circle whatsapp-float">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ config('midtrans.snap_js') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/intlTelInput.min.js"></script>

    @yield('scripts')

    <!-- Tombol WhatsApp -->
    <a href="{{ $website->wa }}" target="_blank"
        class="btn btn-success btn-lg btn-lg-square rounded-circle whatsapp-float">
        <i class="bi bi-whatsapp"></i>
    </a>

    <!-- Tombol Back to Top -->
    <a href="#" class="btn btn-primary btn-lg btn-lg-square rounded-circle back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>

    <script>
        const backToTop = document.querySelector(".back-to-top");

        // Ketika scroll
        window.addEventListener("scroll", () => {
            if (window.scrollY > 100) {
                backToTop.classList.add("show");
            } else {
                backToTop.classList.remove("show");
            }
        });

        // Ketika diklik
        backToTop.addEventListener("click", (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>

</body>

</html>
