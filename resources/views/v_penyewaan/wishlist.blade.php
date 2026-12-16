@extends('v_layouts.app')

@section('content')

<div class="page-title light-background">
    <div class="container">
        <h1>{{ $judul }}</h1>
    </div>
</div>

<div class="container py-5">
    <div class="row gy-4">
        @if(!empty($wishlist))
            @foreach($wishlist as $id => $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        {{-- Tampilkan foto jika ada --}}
                        @if(isset($item['foto']))
                            <img src="{{ asset('storage/img-mobil/' . $item['foto']) }}" class="card-img-top" alt="{{ $item['jenis_mobil'] }}" style="aspect-ratio: 16/9; object-fit: cover;">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item['jenis_mobil'] }}</h5>
                            <p class="card-text text-primary fw-bold">Rp. {{ number_format($item['harga'], 0, ',', '.') }} / Hari</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-dark w-100 mb-2">Sewa Sekarang</a>
                                <a href="{{ route('wishlist.hapus', $id) }}" class="btn btn-outline-danger w-100">Hapus</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12 text-center">
                <p>Wishlist Anda masih kosong.</p>
                <a href="{{ route('mobil.all') }}" class="btn btn-primary">Lihat Mobil</a>
            </div>
        @endif
    </div>
</div>
@endsection
