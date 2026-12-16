@extends('v_layouts.app') 
@section('content') 
<!-- template --> 

<div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
             @foreach ($mobil as $row) 
          <!-- Product 1 -->
          <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
            <div class="product-card">
              <div class="product-image">
                 <img src="{{ asset('storage/img-mobil/thumb_md_' . $row->foto) }}" alt=""  class="img-fluid default-image" alt="Product" loading="lazy">
                 <img src="{{ asset('storage/img-mobil/thumb_md_' . $row->foto) }}" alt=""  class="img-fluid hover-image" alt="Product hover" loading="lazy">
                <div class="product-tags">
                  <span class="badge bg-accent">{{ $row->merk->merk_mobil }}</span>
                </div>
                <div class="product-actions">
                  <button class="btn-wishlist" type="button" aria-label="Add to wishlist">
                    <i class="bi bi-heart"></i>
                  </button>
                  <button class="btn-quickview" type="button" aria-label="Quick view">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
              </div>
              <div class="product-info">
                <h3 class="product-title"><a href="product-details.html">{{ $row->jenis_mobil }}</a></h3>
                <div class="product-price">
                  <span class="current-price"> Rp. {{ number_format($row->harga, 0, ',', '.') }} / Hari</span>
                </div>
                <div class="product-rating">
                <a href="{{ route('mobil.detail', ['id' => $row->mobil_id]) }}" class="main-btn quick-view">Detail Produk</a>
                </div>
                <button class="btn btn-add-to-cart">
                  <i class="bi bi-bag-plus me-2"></i>Boking sekarang
                </button>
              </div>
            </div>
          </div>
          <!-- End Product 1 -->
          @endforeach 
        </div>

      </div>






<!-- end template--> 
@endsection 