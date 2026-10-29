@extends('layouts.main')

@section('content')
    {{-- Indikator Bar Progress Scroll Halaman --}}
    <div id="scroll-progress-bar"></div>

    {{-- CSS Eksternal Landing Page & Swiper --}}
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    {{-- =========================================================================
         BAGIAN 1: REDESIGNED HERO SECTION (CENTERED STAGE, ZERO PHOTOS, ZERO DUMMY DATA)
         ========================================================================= --}}
    <section class="hero-section-centered" id="hero">
        <div class="container position-relative" style="z-index: 2;">
            
            {{-- Eyebrow Badge --}}
            <div class="reveal">
                <div class="hero-eyebrow-pill">
                    <div class="ping-wrapper">
                        <span class="ping-ring"></span>
                        <span class="ping-dot"></span>
                    </div>
                    <span>Sistem Buku Tamu &amp; Presensi Digital Resmi</span>
                </div>
            </div>

            {{-- Main Title --}}
            <h1 class="hero-heading-main reveal reveal-delay-1">
                Kelola Kehadiran &amp; Momen Spesial <br>
                <span class="serif-italic-accent">Modern, Tertata, &amp; Bebas Antrean</span>
            </h1>

            {{-- Lead Description --}}
            <p class="hero-lead-centered reveal reveal-delay-2">
                Tinggalkan pencatatan buku manual. Sambut tamu dengan verifikasi kode QR instan, monitoring kehadiran terintegrasi, cetak nomor meja otomatis, dan buku kenangan digital yang tersimpan rapi.
            </p>

            {{-- FORM PENCARIAN ACARA LANGSUNG DI HERO STAGE (DATA NYATA DARI DATABASE) --}}
            <div class="reveal reveal-delay-3">
                <form action="{{ url('/') }}#event-list" method="GET">
                    <div class="hero-search-wrapper">
                        <i class="bi bi-search hero-search-icon"></i>
                        <input type="text" name="cari" class="hero-search-input" list="mempelaiOptions" placeholder="Ketik nama mempelai, penyelenggara, atau tajuk acara..." value="{{ request('cari') }}" autocomplete="off">
                        <datalist id="mempelaiOptions">
                            @if(isset($mempelaiList))
                                @foreach($mempelaiList as $namaEvent)
                                    <option value="{{ $namaEvent }}">
                                @endforeach
                            @endif
                        </datalist>
                        <button class="hero-search-btn" type="submit">
                            <span>Temukan Undangan</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Quick Action Buttons --}}
            <div class="hero-quick-actions reveal reveal-delay-3">
                <a href="{{ route('ajukan.create') }}" class="btn-hero-primary">
                    <i class="bi bi-calendar-plus"></i>
                    <span>Ajukan Acara Baru</span>
                </a>
                <a href="#event-list" class="btn-hero-secondary">
                    <i class="bi bi-collection"></i>
                    <span>Lihat Daftar Undangan</span>
                </a>
                <a href="#workflow" class="btn-hero-secondary">
                    <i class="bi bi-play-circle"></i>
                    <span>Cara Kerja Sistem</span>
                </a>
            </div>

            {{-- 3 PILAR ARSITEKTUR LAYANAN (ZERO DUMMY DATA, PURE SYSTEM CAPABILITIES) --}}
            <div class="hero-pillars-grid">
                
                {{-- Pilar 1 --}}
                <div class="hero-pillar-card reveal reveal-delay-1">
                    <div class="pillar-icon-box">
                        <i class="bi bi-qr-code-scan"></i>
                    </div>
                    <h3 class="pillar-title">Presensi QR Instan</h3>
                    <p class="pillar-desc">
                        Verifikasi kedatangan tamu dalam waktu kurang dari 2 detik menggunakan kamera smartphone atau barcode scanner meja resepsionis.
                    </p>
                </div>

                {{-- Pilar 2 --}}
                <div class="hero-pillar-card reveal reveal-delay-2">
                    <div class="pillar-icon-box">
                        <i class="bi bi-printer"></i>
                    </div>
                    <h3 class="pillar-title">Cetak Struk &amp; Souvenir</h3>
                    <p class="pillar-desc">
                        Terhubung langsung dengan printer thermal mini untuk mencetak tanda nomor meja tamu serta kupon pengambilan souvenir secara instan.
                    </p>
                </div>

                {{-- Pilar 3 --}}
                <div class="hero-pillar-card reveal reveal-delay-3">
                    <div class="pillar-icon-box">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <h3 class="pillar-title">Arsip Doa &amp; Kehadiran</h3>
                    <p class="pillar-desc">
                        Simpan seluruh ucapan doa restu tamu dan rekapitulasi kehadiran secara digital 100% paperless yang dapat diunduh kapan saja.
                    </p>
                </div>

            </div>

        </div>
    </section>

    {{-- =========================================================================
         TRUST TICKER STRIP (ANIMASI MARQUEE KEUNGGULAN SISTEM)
         ========================================================================= --}}
    <div class="trust-ticker-strip">
        <div class="ticker-track">
            <span class="ticker-item"><i class="bi bi-lightning-charge-fill"></i> Presensi Kilat &lt; 2 Detik</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-qr-code"></i> 100% Paperless &amp; Ramah Lingkungan</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-shield-check"></i> Enkripsi QR Code Anti Duplikasi</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-printer-fill"></i> Cetak Struk &amp; Stiker Meja Thermal</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-pie-chart-fill"></i> Rekapitulasi Kehadiran Akurat</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-heart-fill"></i> Arsip Buku Doa Digital Abadi</span>
            <span class="ticker-dot"></span>
            {{-- Duplikasi untuk infinite smooth loop --}}
            <span class="ticker-item"><i class="bi bi-lightning-charge-fill"></i> Presensi Kilat &lt; 2 Detik</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-qr-code"></i> 100% Paperless &amp; Ramah Lingkungan</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-shield-check"></i> Enkripsi QR Code Anti Duplikasi</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-printer-fill"></i> Cetak Struk &amp; Stiker Meja Thermal</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-pie-chart-fill"></i> Rekapitulasi Kehadiran Akurat</span>
            <span class="ticker-dot"></span>
            <span class="ticker-item"><i class="bi bi-heart-fill"></i> Arsip Buku Doa Digital Abadi</span>
        </div>
    </div>

    {{-- =========================================================================
         BAGIAN 2: WORKFLOW SECTION (CARA KERJA DALAM 3 LANGKAH MUDAH)
         ========================================================================= --}}
    <section class="workflow-section" id="workflow">
        <div class="container">
            
            <div class="section-eyebrow-center reveal">
                <span class="section-tag">ALUR KERJA MUDAH</span>
                <h2 class="section-heading-clean">Bagaimana Sistem Ini Mempermudah Acara Anda</h2>
                <p class="section-subtext">Hanya dengan 3 langkah praktis, kelola seluruh tamu undangan tanpa kerepotan antrean</p>
            </div>

            <div class="row g-4">
                
                <div class="col-md-4 reveal reveal-delay-1">
                    <div class="step-card">
                        <div class="step-number-watermark">01</div>
                        <div class="step-icon-bubble">
                            <i class="bi bi-journal-plus"></i>
                        </div>
                        <h4 class="step-title">Daftarkan Acara</h4>
                        <p class="step-desc">
                            Ajukan tanggal, lokasi, dan data acara Anda. Atur alokasi sesi kedatangan atau meja khusus dengan panel yang mudah digunakan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 reveal reveal-delay-2">
                    <div class="step-card">
                        <div class="step-number-watermark">02</div>
                        <div class="step-icon-bubble">
                            <i class="bi bi-send-check"></i>
                        </div>
                        <h4 class="step-title">Kirim Undangan &amp; QR</h4>
                        <p class="step-desc">
                            Setiap tamu undangan memperoleh tautan digital eksklusif lengkap dengan kode QR unik sebagai identitas presensi resmi acara.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 reveal reveal-delay-3">
                    <div class="step-card">
                        <div class="step-number-watermark">03</div>
                        <div class="step-icon-bubble">
                            <i class="bi bi-qr-code-scan"></i>
                        </div>
                        <h4 class="step-title">Scan Kilat di Lokasi</h4>
                        <p class="step-desc">
                            Di meja penerima tamu, petugas cukup memindai kode QR tamu via kamera HP/Laptop. Kehadiran terverifikasi seketika tanpa antrean.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- =========================================================================
         BAGIAN 3: FITUR UNGGULAN (VALUE PROPOSITIONS DENGAN HOVER MOTION)
         ========================================================================= --}}
    <section class="features-section" id="features">
        <div class="container">
            
            <div class="section-eyebrow-center reveal">
                <span class="section-tag">FITUR EKSKLUSIF</span>
                <h2 class="section-heading-clean">Pengalaman Resepsi Lebih Rapi &amp; Berkesan</h2>
                <p class="section-subtext">Fitur modern yang dirancang untuk mendukung kelancaran momen terpenting Anda</p>
            </div>

            <div class="row g-4">
                
                <div class="col-md-6 col-lg-3 reveal reveal-delay-1">
                    <div class="feature-pill-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-chat-heart"></i>
                        </div>
                        <div>
                            <h5 class="feature-pill-title">Buku Ucapan Digital</h5>
                            <p class="feature-pill-desc">Tamu dapat menuliskan doa restu yang tersimpan abadi dan dapat dibaca kapan saja.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 reveal reveal-delay-2">
                    <div class="feature-pill-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-printer"></i>
                        </div>
                        <div>
                            <h5 class="feature-pill-title">Cetak Struk &amp; Label</h5>
                            <p class="feature-pill-desc">Kompatibel printer thermal untuk cetak nomor meja tamu dan kupon souvenir instan.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 reveal reveal-delay-3">
                    <div class="feature-pill-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <h5 class="feature-pill-title">Statistik Real-Time</h5>
                            <p class="feature-pill-desc">Pantau jumlah tamu yang sudah hadir secara langsung melalui dashboard interaktif.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 reveal reveal-delay-4">
                    <div class="feature-pill-card">
                        <div class="feature-icon-wrapper">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div>
                            <h5 class="feature-pill-title">Aman &amp; Terverifikasi</h5>
                            <p class="feature-pill-desc">Mencegah tamu tidak terdaftar atau duplikasi kehadiran dengan enkripsi kode QR presisi.</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- =========================================================================
         BANNER CAROUSEL (DITAMPILKAN HANYA JIKA ADMIN TELAH MENGUNGGAH BANNER KHUSUS)
         ========================================================================= --}}
    @if(isset($banner) && $banner->count() > 0)
    <section class="banner-slider-section">
        <div class="container">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @foreach ($banner as $b)
                        <div class="swiper-slide">
                            <div class="banner-slide-item">
                                <img src="{{ asset('uploads/galeri/' . $b->gambar) }}" alt="{{ $b->judul ?? 'Banner Acara' }}">
                                @if($b->judul)
                                    <div class="hero-caption-container">
                                        <div class="hero-caption">
                                            <div class="banner-subhead">Featured Event</div>
                                            <h2 class="banner-title">{{ $b->judul }}</h2>
                                            @if($b->keterangan)
                                                <p class="text-white-50 d-none d-md-block mb-3">{{ $b->keterangan }}</p>
                                            @endif
                                            <div>
                                                <a href="#event-list" class="btn-hero-primary py-2 px-3 fs-6">Buka Acara</a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>
    @endif

    {{-- =========================================================================
         BAGIAN 4: DAFTAR UNDANGAN ACARA TERBARU (DATA NYATA DARI DATABASE)
         ========================================================================= --}}
    <div class="container events-container-refined" id="event-list">
        
        <div class="section-eyebrow-center mb-4 reveal">
            <span class="section-tag">AGENDA TERDAFTAR</span>
            <h2 class="section-heading-clean">Daftar Undangan Acara</h2>
            <p class="section-subtext">Pilih acara untuk melihat detail undangan, konfirmasi kehadiran, dan buku tamu</p>
        </div>

        <div class="row g-4 justify-content-center" id="eventCardGrid">
            @forelse ($events as $index => $event)
                <div class="col-md-6 col-lg-4 event-grid-item reveal reveal-delay-{{ ($index % 3) + 1 }}">
                    <div class="event-card">
                        <div class="event-img-wrapper">
                            <div class="date-badge">
                                <div class="fs-4 fw-bold" style="line-height: 1;">{{ \Carbon\Carbon::parse($event->tanggal)->format('d') }}</div>
                                <small class="text-uppercase fw-bold" style="letter-spacing: 0.5px; font-size: 0.72rem;">{{ \Carbon\Carbon::parse($event->tanggal)->format('M Y') }}</small>
                            </div>
                            @if(!empty($event->background) && file_exists(public_path('storage/' . $event->background)))
                                <img src="{{ asset('storage/' . $event->background) }}" alt="{{ $event->nama }}">
                            @else
                                <div class="event-graphic-placeholder">
                                    <i class="bi bi-envelope-paper-heart"></i>
                                    <span>{{ $event->nama }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="card-body-clean">
                            <h5 class="event-title-clean">{{ $event->nama }}</h5>
                            
                            <div class="event-meta-line">
                                <i class="bi bi-calendar3 text-warning"></i>
                                <span>{{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l, d F Y') }}</span>
                            </div>
                            
                            @if(!empty($event->lokasi))
                                <div class="event-meta-line text-truncate mb-3">
                                    <i class="bi bi-geo-alt text-danger"></i>
                                    <span title="{{ $event->lokasi }}">{{ $event->lokasi }}</span>
                                </div>
                            @else
                                <div class="event-meta-line text-muted mb-3">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>Lokasi dikonfirmasi</span>
                                </div>
                            @endif

                            <div class="mt-auto pt-2">
                                <a href="{{ url('event/' . $event->id) }}" class="event-action-btn stretched-link">
                                    <span>Buka Undangan</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 reveal">
                    <div class="py-5 bg-white rounded-4 border p-4 shadow-sm" style="max-width: 480px; margin: auto;">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 2.8rem;"></i>
                        <h4 class="mt-3 fw-bold" style="font-family: 'Cormorant Garamond', serif;">Belum Ada Undangan</h4>
                        <p class="text-muted small">Jadilah yang pertama untuk mendaftarkan buku tamu digital bagi momen spesial Anda.</p>
                        <a href="{{ route('ajukan.create') }}" class="btn-hero-primary mt-2">
                            <span>Ajukan Undangan Sekarang</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- FLOATING BACK TO TOP BUTTON WITH MOTION --}}
    <button type="button" class="back-to-top-btn" id="btnBackToTop" aria-label="Kembali ke atas">
        <i class="bi bi-chevron-up fs-5"></i>
    </button>

    {{-- SCRIPTS SWIPER JIKA ADA BANNER DARI DATABASE --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // -------------------------------------------------------------
            // 1. SCROLL REVEAL ANIMATIONS (INTERSECTION OBSERVER)
            // -------------------------------------------------------------
            const revealElements = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    root: null,
                    threshold: 0.12,
                    rootMargin: "0px 0px -40px 0px"
                });

                revealElements.forEach(el => revealObserver.observe(el));
            } else {
                revealElements.forEach(el => el.classList.add('is-visible'));
            }

            // -------------------------------------------------------------
            // 2. SCROLL PROGRESS BAR & NAVBAR ELEVATION MOTION
            // -------------------------------------------------------------
            const progressBar = document.getElementById('scroll-progress-bar');
            const navbar = document.querySelector('.navbar-wedding');
            const backToTopBtn = document.getElementById('btnBackToTop');

            window.addEventListener('scroll', function () {
                const scrollTop = window.scrollY || document.documentElement.scrollTop;
                const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrollPercent = (scrollTop / docHeight) * 100;

                // Update Reading Progress Bar
                if (progressBar) {
                    progressBar.style.width = scrollPercent + '%';
                }

                // Navbar Blur & Elevation on Scroll
                if (navbar) {
                    if (scrollTop > 35) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                }

                // Floating Back to Top Button
                if (backToTopBtn) {
                    if (scrollTop > 350) {
                        backToTopBtn.classList.add('show');
                    } else {
                        backToTopBtn.classList.remove('show');
                    }
                }
            }, { passive: true });

            // Back to Top Click
            if (backToTopBtn) {
                backToTopBtn.addEventListener('click', function () {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // -------------------------------------------------------------
            // 3. SMOOTH SCROLL UNTUK ANCHOR LINKS (#workflow, #event-list, dll)
            // -------------------------------------------------------------
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('href');
                    if (targetId && targetId !== '#') {
                        const targetElement = document.querySelector(targetId);
                        if (targetElement) {
                            e.preventDefault();
                            targetElement.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });

            // -------------------------------------------------------------
            // 4. SWIPER SLIDER (BANNER CAROUSEL OPSIONAL DARI DATABASE)
            // -------------------------------------------------------------
            if (document.querySelector('.mySwiper')) {
                new Swiper(".mySwiper", {
                    loop: true,
                    effect: "fade",
                    speed: 1000,
                    autoplay: { delay: 4500, disableOnInteraction: false },
                    pagination: { el: ".swiper-pagination", clickable: true },
                    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
                });
            }
        });
    </script>
@endsection
