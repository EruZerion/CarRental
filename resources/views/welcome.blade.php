<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>R-car</title>
    <link rel="stylesheet" href="{{ asset('frontend/dist/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        {{-- <div class="navbar">
            <ul>
                <img src="{{ asset('backend/assets/img/kaiadmin/remove1.png') }}" alt="navbar brand" class="navbar-brand" height="20" />
                <li><a href="#">Beranda</a></li>
                <li><a href="#">Mobil</a></li>
                <li><a href="#">Layanan & Manfaat kami</a></li>
                <li class="box-masuk"><a href="#">Masuk/Daftar</a></li>
            </ul>
        </div> --}}
        <nav class="navbar">
            <div class="logo">
                <img src="{{ asset('backend/assets/img/kaiadmin/remove1.png') }}"  alt="Logo" />
            </div>
            <ul class="nav-links">
                <li><a href="#" class="active">BERANDA</a></li>
                <li><a href="#mobil">MOBIL</a></li>
                <li><a href="#">MESSAGE</a></li>
                <li><a href="#kami">LAYANAN & MANFAAT KAMI</a></li>
            </ul>
            <div class="login-register">
                <a href="#">Login / Register</a>
            </div>
        </nav>
        <div class="hero">
            <div class="box-gambar">
                <img src="{{ asset("frontend/img/cover.png") }}" width="140%" alt="">
            </div>
            <div class="box-hero">
                <h1>Perjalanan Nyaman, Pilihan Mobil Ditangan Anda</h1>
                <p></p>
                <h3>kami menyediakan salah satu layanan terbaik dipasaran, kami adalah salah satu tujuan utama anda untuk penyewaan mobil</h3>
            </div>
        </div>
        <div class="mobil-content">
            <h1 id="mobil">Mobil</h1>
            <div class="mobil-box1">
                <div class="text-mobil">
                   <h3 class="judul">Hiace Premio Standar
                </h3> <br><br>
                <div class="rincian-box">
                    <i class="bi bi-people-fill">  <b></b> 14 Seats</i> <br><br>
                    <i class="bi bi-suitcase-fill">  <b></b> 9 Suitcase</i> <br><br>
                    <i class="bi bi-cash-coin"> <b></b> Rp.1.500.000 / Hari</i>
                    <p></p>
                   
                </div>
                <br><br><br><br>
                <button>Check Out</button>
                </div>
                <div class="gambar-mobil">
                    <img src="{{ asset("frontend/img/mobil1.png") }}" alt="mobil1" width="130%">
                </div>
               </div>
            <div class="mobil-box1"> <div class="text-mobil">
                <h3 class="judul">Hiace Premio Luxury
             </h3> <br><br>
             <div class="rincian-box">
                 <i class="bi bi-people-fill">  <b></b> 8 Seats</i> <br><br>
                 <i class="bi bi-suitcase-fill">  <b></b> 8 Suitcase</i> <br><br>
                 <i class="bi bi-cash-coin"> <b></b> Rp.2.500.000 / Hari</i>
                 <p></p>
                
             </div>
             <br><br><br><br>
             <button>Check Out</button>
             </div>
             <div class="gambar-mobil">
                 <img src="{{ asset("frontend/img/mobil1.png") }}" alt="mobil1" width="130%">
             </div>
            </div>
            <div class="mobil-box2">
                <div class="text-mobil2">
                   <h3 class="judul">Hiace Premio Standar
                </h3> <br><br>
                <div class="rincian-box2">
                    <i class="bi bi-people-fill">  <b></b> 14 Seats</i> <br><br>
                    <i class="bi bi-suitcase-fill">  <b></b> 9 Suitcase</i> <br><br>
                    <i class="bi bi-cash-coin"> <b></b> Rp.1.500.000 / Hari</i>
                    <p></p>
                   
                </div>
                <br><br><br><br>
                <button>Check Out</button>
                </div>
                <div class="gambar-mobil2">
                    <img src="{{ asset("frontend/img/mobil1.png") }}" alt="mobil1" width="130%">
                </div>
               </div>
            <div class="mobil-box2"> <div class="text-mobil2">
                <h3 class="judul">Hiace Premio Luxury
             </h3> <br><br>
             <div class="rincian-box2">
                 <i class="bi bi-people-fill">  <b></b> 8 Seats</i> <br><br>
                 <i class="bi bi-suitcase-fill">  <b></b> 8 Suitcase</i> <br><br>
                 <i class="bi bi-cash-coin"> <b></b> Rp.2.500.000 / Hari</i>
                 <p></p>
                
             </div>
             <br><br><br><br>
             <button>Check Out</button>
             </div>
             <div class="gambar-mobil2">
                 <img src="{{ asset("frontend/img/mobil1.png") }}" alt="mobil1" width="130%">
             </div>
            </div></div></div>
           
        </div>
        <div class="content-kami" id="kami">
            <h2>Layanan & Manfaat kami</h2>
            <div class="content-box">
                <div class="text-box">
                    <p class="judul">Penjemputan & Pengembalian</p>
                    <p>kami menyediakan opsi penjemputan dan pengantaran gratis. Anda dapat memesan limosin dan mendapatkannya dengan cepat.</p>
                </div>
                <div class="text-box">
                    <p class="judul">Pengemudi pribadi</p>
                <p>kami juga menawarkan sopir pribadi untuk limo Anda jika Anda mencari seseorang yang berpengalaman mengemudikan limo.</p></div>
                <div class="text-box">
                    <p class="judul">Pembatalan Gratis</p>
                <p>Kami memiliki layanan pembatalan gratis untuk pelanggan kami. Anda dapat membatalkan pesanan Anda tanpa ragu-ragu.</p></div>
            </div>
           
        </div>
        <div class="footer">
           <div class="footer-box">
            <div class="text-footer">
                <p class="judul">Perusahaan</p>
                <p> <a href="#">BERANDA</a></p>
                <p><a href="#mobil">MOBIL</a></p>
                <p><a href="#kami">MESSAGE</a></p>
                <p><a href="#">Login / Sign Up</a></p>
            </div>
           </div>
           <div class="footer-box">
            <div class="text-footer">
                <p class="judul">Info Kontak</p>
                <p> 087871780272</p>
                <p>jl Kaliabang barat daya
                </p>
            </div>
           </div>
           <div class="footer-box">
            <div class="text-footer">
                <p class="judul">Sosial Media</p>
                <p class="media"><a href=""> <i class="bi bi-instagram"></i></a></p>
                <p class="media"><a href=""><i class="bi bi-twitter-x"></i></a></p>
                <p class="media"><a href=""><i class="bi bi-youtube"></i></a></p>
                <p class="media"><a href=""><i class="bi bi-whatsapp"></i></a></p>
            </div>
           </div>
        </div>
        
        <div class="copy"><p class="text">Copyright 2025.R-car rental mobil. All rights reserved</p></div>
    </div>
</body>
</html>