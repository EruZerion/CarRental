@extends('v_layouts.app') 

@section('content') 

<!-- Judul Halaman -->
<div class="page-title light-background">
  <div class="container d-lg-flex justify-content-between align-items-center">
    <h1 class="mb-2 mb-lg-0">Daftar Mobil</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ route('beranda') }}">Home</a></li>
        <li class="current">Mobil</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<!-- Konten Daftar Mobil -->
<div class="container py-4" data-aos="fade-up" data-aos-delay="100">
  <div class="row gy-4">
    @foreach ($mobil as $row) 
      <!-- Kolom Produk, `d-flex` dan `align-items-stretch` membuat kolom flex dan isinya meregang sama tinggi -->
      <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
        
        <!-- Kartu Produk -->
        <!-- `h-100` membuat kartu mengisi 100% tinggi kolom. -->
        <!-- `d-flex flex-column` membuat konten di dalam kartu tersusun vertikal. -->
        <div class="product-card h-100 d-flex flex-column w-100">
          
          <!-- Gambar Produk -->
          <div class="product-image">
            <img src="{{ asset('storage/img-mobil/thumb_md_' . $row->foto) }}" class="img-fluid default-image" alt="{{ $row->jenis_mobil }}" loading="lazy">
            <div class="product-tags">
              <span class="badge bg-accent">{{ $row->merk->merk_mobil }}</span>
            </div>
          </div>
          
          <!-- Info Produk -->
          <!-- `flex-grow-1` membuat bagian info ini mengambil sisa ruang yang tersedia, mendorong tombol ke bawah. -->
          <div class="product-info p-3 d-flex flex-column flex-grow-1">
            <h3 class="product-title"><a href="{{ route('mobil.detail', ['id' => $row->mobil_id]) }}">{{ $row->jenis_mobil }}</a></h3>
            <div class="product-price">
              <span class="current-price fw-bold">Rp. {{ number_format($row->harga, 0, ',', '.') }} / Hari</span>
            </div>
            
            <!-- Wrapper Tombol -->
            <!-- `mt-auto` (margin-top: auto) akan mendorong grup tombol ini ke bagian paling bawah dari `product-info`. -->
            <div class="mt-auto pt-3">
              <a href="{{ route('mobil.detail', ['id' => $row->mobil_id]) }}" class="btn btn-outline-dark w-100 mb-2">Detail Produk</a>
              <a href="/sewa/create/{{ $row->mobil_id }}" class="btn btn-primary w-100">
                  <i class="bi bi-bag"></i>
                  <span>Sewa Sekarang</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    @endforeach 
  </div>

  <!-- Pagination -->
  <div class="d-flex justify-content-center mt-5">
    {{-- Aktifkan baris ini setelah Anda menyiapkan pagination view kustom jika diperlukan --}}
    {{-- {{ $mobil->links('vendor.pagination.custom') }} --}}
  </div> 
</div>

@endsection 