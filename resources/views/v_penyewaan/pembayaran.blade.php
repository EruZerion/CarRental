@extends('v_layouts.app')

@section('content')

{{-- CSS Tambahan untuk penyesuaian tampilan kartu --}}
@push('styles')
<style>
    .payment-summary-card {
        border: 1px solid #e9ecef;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.05);
    }
    .list-group-item {
        background-color: #fff;
        border-color: rgba(0,0,0,.075);
    }
    .summary-item strong {
        color: #495057; /* Sedikit lebih lembut dari hitam pekat */
    }
</style>
@endpush

{{-- Script Midtrans Snap.js (Pastikan ini ada di layout utama Anda atau di sini) --}}
@push('scripts')
{{-- Ganti URL ke production saat sudah live --}}
<script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}"></script>
@endpush

{{-- Judul Halaman --}}
<div class="page-title light-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Konfirmasi Pembayaran</h1>
        <nav class="breadcrumbs">
            <ol>
                <li><a href="{{ route('beranda') }}">Home</a></li>
                <li>Pemesanan</li>
                <li class="current">Pembayaran</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Bagian Pembayaran --}}
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Menampilkan pesan notifikasi jika ada --}}
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card payment-summary-card rounded-4">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="mb-0">Rincian Pesanan #{{ $penyewaan->penyewaan_id }}</h5>
                </div>
                <div class="card-body p-4">
                    {{-- Detail Pemesanan --}}
                    <h6 class="text-muted mb-3">Detail Penyewa & Kendaraan</h6>
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="summary-item">Nama Penyewa</span>
                            {{-- PERBAIKAN: Menggunakan null safe operator (?->) dan fallback ke data Auth --}}
                            <strong>{{ $penyewaan->user?->nama ?? Auth::user()->nama }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="summary-item">Mobil</span>
                            <strong>{{ $penyewaan->mobil->jenis_mobil }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="summary-item">No. Polisi</span>
                            <span class="badge bg-dark">{{ $penyewaan->mobil->nopolisi }}</span>
                        </li>
                    </ul>

                    {{-- Detail Jadwal & Biaya --}}
                    <h6 class="text-muted mb-3">Jadwal & Rincian Biaya</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="summary-item">Tanggal Sewa</span>
                            <strong>{{ \Carbon\Carbon::parse($penyewaan->sewa)->isoFormat('D MMMM YYYY') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="summary-item">Tanggal Kembali</span>
                            <strong>{{ \Carbon\Carbon::parse($penyewaan->kembali)->isoFormat('D MMMM YYYY') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 mt-3 pt-3 border-top">
                            <strong class="fs-5">TOTAL PEMBAYARAN</strong>
                            <strong class="fs-4 text-primary">Rp. {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</strong>
                        </li>
                    </ul>

                </div>
                <div class="card-footer border-0 p-4">
                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg" id="pay-button">Bayar Sekarang</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script type="text/javascript">
    // Ambil tombol pembayaran
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
      // Panggil Snap.js untuk membuka popup pembayaran
      window.snap.pay('{{ $snapToken }}', {
        onSuccess: function(result){
          /* Anda bisa menangani hasil sukses di sini, misalnya: */
          console.log('Payment Success:', result);
          window.location.href = "{{ route('penyewaan.histori') }}";
          alert("Pembayaran Berhasil!");
        },
        onPending: function(result){
          /* Status pembayaran pending. Anda bisa beri notifikasi */
          console.log('Payment Pending:', result);
          alert("Menunggu pembayaran Anda!");
        },
        onError: function(result){
          /* Gagal memproses pembayaran */
          console.error('Payment Error:', result);
          alert("Pembayaran Gagal!");
        },
        onClose: function(){
          /* Pelanggan menutup popup tanpa menyelesaikan pembayaran */
          console.log('Popup closed');
          alert('Anda menutup popup tanpa menyelesaikan pembayaran.');
        }
      })
    });
</script>

@endsection
