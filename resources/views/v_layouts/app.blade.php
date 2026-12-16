<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>mobil mobilan</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" />
  <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/swiper-bundle.min.css') }}" />
  <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/aos.css') }}" />
  <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/glightbox.min.css') }}" />
  <link type="text/css" rel="stylesheet" href="{{ asset('frontend/css/drift-basic.css') }}" />

  <link rel="stylesheet" href="{{ asset('frontend/css/main.css') }}">
  <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}">
  </script>

</head>

<body class="index-page">

  <header id="header" class="header position-relative">
    <div class="col-lg-4 col-md-12 text-center">
      <div class="announcement-slider swiper init-swiper">
        <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 600,
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": 1,
            "direction": "vertical",
            "effect": "slide"
          }
        </script>
      </div>
    </div>

    <div class="main-header">
      <div class="container-fluid container-xl">
        <div class="d-flex py-3 align-items-center justify-content-between">
          <a href="index.html" class="logo d-flex align-items-center">
            <h1 class="sitename">R-Cars</h1>
          </a>

          <div class="header-actions d-flex align-items-center justify-content-end">
            <button class="header-action-btn mobile-search-toggle d-xl-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch" aria-expanded="false" aria-controls="mobileSearch">
              <i class="bi bi-search"></i>
            </button>

            <a href="{{ route('wishlist.index') }}" class="header-action-btn">
              <i class="bi bi-car-front"></i>
            </a>

            @if (Auth::check())
            <div class="dropdown account-dropdown">
              <button class="header-action-btn" data-bs-toggle="dropdown">
                <i class="bi bi-person"></i>
              </button>
              <strong class="text-uppercase">{{ Auth::user()->nama }}<i class="fa fa-caret-down"></i></strong>
              <div class="dropdown-menu">
                <div class="dropdown-header">
                  <h6>Welcome to <span class="sitename">R-Cars</span></h6>
                </div>
                <div class="dropdown-body">
                  <a class="dropdown-item d-flex align-items-center" href="{{ route('customer.akun', ['id' => Auth::user()->id]) }}">
                    <i class="bi bi-person-circle me-2"></i>
                    <span>My Profile</span>
                  </a>
                  <a href="#" class="btn btn-outline-primary w-100 mt-3" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">Keluar</a>
                  <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                  </form>
                  </div>
                @else
                <div class="dropdown-footer">
                  <a href="{{ route('auth.redirect') }}" class="btn btn-primary w-100 mb-2">Masuk</a>
                </div>
              </div>
            </div>
            @endif

            <i class="mobile-nav-toggle d-xl-none bi bi-list me-0"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="header-nav">
      <div class="container-fluid container-xl">
        <div class="position-relative">
          <nav id="navmenu" class="navmenu">
            <ul>
              <li><a href="{{ route('beranda') }}" class="active">Home</a></li>
              <li><a href="{{ route('mobil.all') }}">Mobil</a></li>
              <li><a href="{{ route('about') }}">Tentang kami</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </header>

  @if (request()->segment(1) == '' || request()->segment(1) == 'beranda')
  <main class="main">
    <section class="ecommerce-hero-1 hero section" id="hero">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 content-col" data-aos="fade-right" data-aos-delay="100">
            <div class="content">
              <span class="promo-badge">New Rental Cars 2025</span>
              <h1>Perjalanan Nyaman <span>Pilihan</span> Mobil Ditangan Anda</h1>
              <p>Kami menyediakan salah satu layanan terbaik di pasaran, kami adalah salah satu tujuan utama Anda untuk penyewaan mobil.</p>
              <div class="hero-cta">
                <a href="{{ isset($row) ? route('sewa.create', ['mobil_id' => $row->mobil_id]) : route('mobil.all') }}" class="btn btn-shop">Sewa Sekarang <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('mobil.all') }}" class="btn btn-collection">Lihat Mobil</a>
              </div>
            </div>
          </div>
          <div class="col-lg-6 image-col" data-aos="fade-left" data-aos-delay="200">
            <div class="hero-image">
              <img src="{{ asset('berandam/img-beranda.png') }}" alt="Fashion Product" class="main-product" loading="lazy">
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="info-cards" class="info-cards section light-background">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4 justify-content-center">
          <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
            <div class="info-card text-center">
              <div class="icon-box">
                <i class="bi bi-truck"></i>
              </div>
              <h3>Free Shipping</h3>
              <p>Nikmati layanan antar dan jemput mobil langsung ke lokasi Anda tanpa biaya tambahan. Praktis dan hemat waktu!.</p>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
            <div class="info-card text-center">
              <div class="icon-box">
                <i class="bi bi-piggy-bank"></i>
              </div>
              <h3>Money Back Guarantee</h3>
              <p>Pemesanan dibatalkan? Tenang, kami siap mengembalikan uang Anda sesuai kebijakan yang berlaku.</p>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
            <div class="info-card text-center">
              <div class="icon-box">
                <i class="bi bi-percent"></i>
              </div>
              <h3>Discount Offers</h3>
              <p>Dapatkan harga spesial dan potongan harga untuk sewa mobil harian, mingguan, hingga bulanan!.</p>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
            <div class="info-card text-center">
              <div class="icon-box">
                <i class="bi bi-headset"></i>
              </div>
              <h3>24/7 Support</h3>
              <p>Tim kami siap membantu Anda kapan saja, baik untuk pemesanan, perubahan jadwal, atau bantuan darurat di jalan.</p>
            </div>
          </div>
          </div>
      </div>
    </section>
    <section id="category-cards" class="category-cards section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="category-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "autoplay": {
                "delay": 5000,
                "disableOnInteraction": false
              },
              "grabCursor": true,
              "speed": 600,
              "slidesPerView": "auto",
              "spaceBetween": 20,
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 2,
                  "spaceBetween": 15
                },
                "576": {
                  "slidesPerView": 3,
                  "spaceBetween": 15
                },
                "768": {
                  "slidesPerView": 4,
                  "spaceBetween": 20
                },
                "992": {
                  "slidesPerView": 5,
                  "spaceBetween": 20
                },
                "1200": {
                  "slidesPerView": 6,
                  "spaceBetween": 20
                }
              }
            }
          </script>
        </div>
      </div>
    </section>
    <section id="best-sellers" class="best-sellers section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Best Sellers</h2>
        <p>Mesin bertenaga, desain mewah, dan pengalaman berkendara yang tak terlupakan. Pilihan sempurna untuk momen spesial atau sekadar memanjakan diri.</p>
      </div>
      @endif

      @yield('content')
    </section>
  </main>

  <footer id="footer" class="footer">
    <div class="footer-main">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="footer-widget footer-about">
              <a href="index.html" class="logo">
                <span class="sitename">R-Cars</span>
              </a>
              <p>R-Cars adalah layanan rental mobil terpercaya yang siap menemani perjalanan Anda dengan aman, nyaman, dan harga terjangkau.</p>
              <div class="footer-contact mt-4">
                <div class="contact-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>Jl. Merdeka No. 123, Jakarta Pusat, Indonesia</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-telephone"></i>
                  <span>+62 87871780272</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-envelope"></i>
                  <span>rcarwp3@gmail.com</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 col-sm-6">
            <div class="footer-widget">
              <h4>Layanan</h4>
              <ul class="footer-links">
                <li><a href="{{ route('mobil.all') }}">Daftar Mobil</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
              </ul>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 col-sm-6">
            <div class="footer-widget">
              <h4>Bantuan</h4>
              <ul class="footer-links">
                <li><a href="support.html">Pusat Bantuan</a></li>
                <li><a href="terms.html">Syarat & Ketentuan</a></li>
                <li><a href="policy.html">Kebijakan Privasi</a></li>
                <li><a href="contact.html">Hubungi Kami</a></li>
              </ul>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 col-sm-6">
            <div class="footer-widget">
              <h4>Tentang Kami</h4>
              <ul class="footer-links">
                <li><a href="about.html">Profil Perusahaan</a></li>
                <li><a href="team.html">Tim Kami</a></li>
                <li><a href="testimonials.html">Testimoni</a></li>
                <li><a href="career.html">Karier</a></li>
              </ul>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="footer-widget">
              <h4>Ikuti Kami</h4>
              <p>Dapatkan update dan promo menarik melalui media sosial kami.</p>
              <div class="social-links mt-3">
                <div class="social-icons">
                  <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/nauvalfdss/" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                  <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                  <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container">
        <div class="copyright text-center">
          <p>© <span>2025</span> <strong class="sitename">R-Cars</strong>. Semua Hak Dilindungi.</p>
        </div>
      </div>
    </div>
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('frontend/js/validate.js') }}"></script>
  <script src="{{ asset('frontend/js/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('frontend/js/aos.js') }}"></script>
  <script src="{{ asset('frontend/js/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('frontend/js/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('frontend/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('frontend/js/Drift.min.js') }}"></script>
  <script src="{{ asset('frontend/js/purecounter_vanilla.js') }}"></script>

  <script src="{{ asset('frontend/js/main.js') }}"></script>

</body>

</html>