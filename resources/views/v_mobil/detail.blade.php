@extends('v_layouts.app')

@section('content')

<!-- Judul Halaman -->
<div class="page-title light-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">{{ $judul }}</h1>
        <nav class="breadcrumbs">
            <ol>
                <li><a href="{{ route('beranda') }}">Home</a></li>
                <li class="current">{{ $row->jenis_mobil }}</li>
            </ol>
        </nav>
    </div>
</div>
<!-- End Page Title -->

<!-- Bagian Detail Mobil -->
<section id="product-details" class="product-details section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row">

            <!-- Kolom Gambar Mobil -->
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
                <div class="product-images">
                    <div class="main-image-container">
                        <img 
                            src="{{ asset('storage/img-mobil/thumb_md_' . $row->foto) }}" 
                            alt="Gambar {{ $row->jenis_mobil }}" 
                            class="img-fluid drift-zoom" 
                            id="main-product-image"
                            data-zoom="{{ asset('storage/img-mobil/' . $row->foto) }}"
                        >
                    </div>
                </div>
            </div>

            <!-- Kolom Info Mobil -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <div class="product-info">
                    <div class="product-meta mb-3">
                        <span class="product-category">{{ $row->merk->merk_mobil }}</span>
                        <div class="product-rating">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                        </div>
                    </div>
                    <h1 class="product-title h2">{{ $row->jenis_mobil }}</h1>
                    <div class="product-price-container my-3">
                        <span class="current-price h3 text-primary">Rp. {{ number_format($row->harga, 0, ',', '.') }}/Hari</span>
                    </div>
                    <hr class="my-4">
                    <div class="additional-details mb-4">
                        <div class="detail-item mb-2">
                            <strong>Nomor Polisi:</strong>
                            <span class="badge bg-secondary">{{ $row->nopolisi }}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Denda Keterlambatan:</strong>
                            <span class="text-danger">Rp. {{ number_format($row->total_denda, 0, ',', '.') }} / Hari</span>
                        </div>
                    </div>
                    <div class="product-actions mt-4 d-flex align-items-center">
                        <!-- Tombol Wishlist dengan perbaikan pada 'value' -->
                        <form action="{{ route('wishlist.tambah') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="mobil_id" value="{{ $row->mobil_id }}">
                            <button type="submit" class="btn btn-outline-primary me-2">
                                <i class="bi bi-heart"></i> Wishlist
                            </button>
                        </form>
                        
                        <!-- Tombol Sewa Sekarang -->
                        <a href="{{ route('sewa.create', ['mobil_id' => $row->mobil_id]) }}" class="btn btn-primary">
                            <i class="bi bi-lightning-fill"></i> Sewa Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Tabs (Deskripsi, Spesifikasi, Review) -->
        <div class="row mt-5">
            <div class="col-12">
                <ul class="nav nav-tabs" id="productTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description-tab-pane" type="button" role="tab" aria-controls="description-tab-pane" aria-selected="true">Deskripsi</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="specifications-tab" data-bs-toggle="tab" data-bs-target="#specifications-tab-pane" type="button" role="tab" aria-controls="specifications-tab-pane" aria-selected="false">Spesifikasi</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-tab-pane" type="button" role="tab" aria-controls="reviews-tab-pane" aria-selected="false">Review</button>
                    </li>
                </ul>
                <div class="tab-content pt-4" id="productTabsContent">
                    <!-- Konten Tab Deskripsi -->
                    <div class="tab-pane fade show active" id="description-tab-pane" role="tabpanel" aria-labelledby="description-tab" tabindex="0">
                        <div class="product-description">
                            {!! $row->detail !!}
                        </div>
                    </div>
                    <!-- Konten Tab Spesifikasi -->
                    <!-- Specifications Tab -->
                    <div class="tab-pane fade" id="specifications" role="tabpanel"
                        aria-labelledby="specifications-tab">
                        <div class="product-specifications">
                            <p>{!! $row->spec !!}</p>
                        </div>
                    </div>
                    <!-- Konten Tab Review -->
                    <div class="tab-pane fade" id="reviews-tab-pane" role="tabpanel" aria-labelledby="reviews-tab" tabindex="0">
                        {{-- Logika untuk menampilkan form review dibungkus dalam satu blok komentar --}}
                        
                        {{-- @auth
                            @if(Auth::user()->hasRented($row->id) && !Auth::user()->hasReviewed($row->id))
                            <h4>Tulis Review Anda</h4>
                            <form action="{{ route('review.store', $row->id) }}" method="POST" class="review-form">
                                @csrf
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating Anda</label>
                                    <select class="form-select" name="rating" id="rating">
                                        <option value="5">5 Bintang - Sempurna</option>
                                        <option value="4">4 Bintang - Sangat Baik</option>
                                        <option value="3">3 Bintang - Cukup</option>
                                        <option value="2">2 Bintang - Buruk</option>
                                        <option value="1">1 Bintang - Sangat Buruk</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Ulasan Anda</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Bagaimana pengalaman Anda dengan mobil ini?"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Kirim Review</button>
                            </form>
                            <hr class="my-4">
                            @endif
                        @endauth --}}
                       

                        <h4>Ulasan Pelanggan</h4>
                        {{-- Loop untuk menampilkan review yang ada dibungkus dalam satu blok komentar --}}
                        
                        {{-- @forelse ($row->reviews as $review)
                        <div class="review-item border-bottom pb-3 mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <strong class="me-2">{{ $review->user->name }}</strong>
                                <div class="product-rating">
                                    @for ($i = 0; $i < 5; $i++)
                                        @if ($i < $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0">{{ $review->comment }}</p>
                            <small class="text-muted">{{ $review->created_at->format('d F Y') }}</small>
                        </div>
                        @empty
                        <p>Belum ada review untuk mobil ini. Jadilah yang pertama memberikan ulasan!</p>
                        @endforelse --}}
                        <p>Belum ada review untuk mobil ini. Jadilah yang pertama memberikan ulasan!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /End Product Details Section -->

@endsection
