@extends('v_layouts.app') 
@section('content') 

<div class="page-title light-background">
  <div class="container d-lg-flex justify-content-between align-items-center">
    <h1 class="mb-2 mb-lg-0">Tentang Kami</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ route('beranda') }}">Home</a></li>
        <li class="current">Tentang Kami</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<!-- About 2 Section -->
<section id="about-2" class="about-2 section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <span class="section-badge"><i class="bi bi-info-circle"></i> Tentang Kami</span>
    <div class="row">
      <div class="col-lg-6">
        <h2 class="about-title">Solusi Rental Mobil yang Mudah, Cepat, dan Terpercaya</h2>
        <p class="about-description">Kami adalah penyedia jasa rental mobil yang berkomitmen memberikan pelayanan terbaik untuk kebutuhan transportasi Anda, baik untuk perjalanan bisnis, wisata, maupun keperluan pribadi lainnya.</p>
      </div>
      <div class="col-lg-6">
        <p class="about-text">Dengan armada mobil yang lengkap dan kondisi terawat, kami memastikan kenyamanan dan keamanan selama perjalanan Anda. Proses pemesanan mudah secara online dan harga yang transparan menjadi keunggulan utama kami.</p>
        <p class="about-text">Kami melayani rental harian, mingguan, maupun bulanan dengan sopir maupun lepas kunci. Kepuasan pelanggan adalah prioritas kami dalam setiap layanan yang kami berikan.</p>
      </div>
    </div>

    <div class="row features-boxes gy-4 mt-3">
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-box">
          <div class="icon-box">
            <i class="bi bi-bullseye"></i>
          </div>
          <h3><a href="#" class="stretched-link">Tepat Waktu</a></h3>
          <p>Armada kami selalu siap digunakan sesuai waktu yang telah dijadwalkan tanpa keterlambatan.</p>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-box">
          <div class="icon-box">
            <i class="bi bi-person-check"></i>
          </div>
          <h3><a href="#" class="stretched-link">Sopir Profesional</a></h3>
          <p>Tim sopir kami berpengalaman, ramah, dan memiliki pengetahuan rute yang luas untuk kenyamanan Anda.</p>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
        <div class="feature-box">
          <div class="icon-box">
            <i class="bi bi-clipboard-data"></i>
          </div>
          <h3><a href="#" class="stretched-link">Harga Transparan</a></h3>
          <p>Tidak ada biaya tersembunyi. Semua tarif ditampilkan dengan jelas sebelum Anda memesan.</p>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-lg-12" data-aos="zoom-in" data-aos-delay="200">
        <div class="video-box">
          <img src="assets/img/about/about-wide-1.webp" class="img-fluid" alt="Video Thumbnail">
          <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox pulsating-play-btn"></a>
        </div>
      </div>
    </div>

  </div>

</section><!-- /About 2 Section -->

<!-- Stats Section -->
<section id="stats" class="stats section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row align-items-center">
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="avatars d-flex align-items-center">
          <img src="assets/img/person/person-m-2.webp" alt="Avatar 1" class="rounded-circle" loading="lazy">
          <img src="assets/img/person/person-m-3.webp" alt="Avatar 2" class="rounded-circle" loading="lazy">
          <img src="assets/img/person/person-f-5.webp" alt="Avatar 3" class="rounded-circle" loading="lazy">
          <img src="assets/img/person/person-m-5.webp" alt="Avatar 4" class="rounded-circle" loading="lazy">
        </div>
      </div>

      <div class="col-lg-8">
        <div class="row counters">
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <h2><span data-purecounter-start="0" data-purecounter-end="185" data-purecounter-duration="1" class="purecounter"></span>+</h2>
            <p>Mobil Tersedia</p>
          </div>

          <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
            <h2><span data-purecounter-start="0" data-purecounter-end="32000" data-purecounter-duration="1" class="purecounter"></span>+</h2>
            <p>KM Perjalanan</p>
          </div>

          <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
            <h2><span data-purecounter-start="0" data-purecounter-end="128" data-purecounter-duration="1" class="purecounter"></span>+</h2>
            <p>Klien Puas</p>
          </div>
        </div>
      </div>
    </div>
  </div>

</section><!-- /Stats Section -->

<!-- Testimonials Section -->
<section id="testimonials" class="testimonials section">

  <div class="container">
    <div class="testimonial-masonry">

      <div class="testimonial-item" data-aos="fade-up">
        <div class="testimonial-content">
          <div class="quote-pattern">
            <i class="bi bi-quote"></i>
          </div>
          <p>Pelayanannya sangat ramah dan mobilnya dalam kondisi prima. Sangat direkomendasikan!</p>
          <div class="client-info">
            <div class="client-image">
              <img src="assets/img/person/person-f-7.webp" alt="Client">
            </div>
            <div class="client-details">
              <h3>Andini Rahma</h3>
              <span class="position">Customer</span>
            </div>
          </div>
        </div>
      </div>

      <div class="testimonial-item highlight" data-aos="fade-up" data-aos-delay="100">
        <div class="testimonial-content">
          <div class="quote-pattern">
            <i class="bi bi-quote"></i>
          </div>
          <p>Booking sangat mudah lewat website, dan mobil langsung diantar ke lokasi. Sangat praktis!</p>
          <div class="client-info">
            <div class="client-image">
              <img src="assets/img/person/person-m-7.webp" alt="Client">
            </div>
            <div class="client-details">
              <h3>Dimas Putra</h3>
              <span class="position">Customer</span>
            </div>
          </div>
        </div>
      </div>

      <div class="testimonial-item" data-aos="fade-up" data-aos-delay="200">
        <div class="testimonial-content">
          <div class="quote-pattern">
            <i class="bi bi-quote"></i>
          </div>
          <p>Sudah beberapa kali pakai jasa rental ini, selalu puas dengan pelayanannya.</p>
          <div class="client-info">
            <div class="client-image">
              <img src="assets/img/person/person-f-8.webp" alt="Client">
            </div>
            <div class="client-details">
              <h3>Lina Widya</h3>
              <span class="position">Customer</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

</section><!-- /Testimonials Section -->

@endsection
