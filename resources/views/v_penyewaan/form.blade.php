@extends('v_layouts.app')

@section('content')

{{-- CSS Tambahan untuk penyesuaian minor --}}
@push('styles')
<style>
    .summary-card {
        position: sticky;
        top: 2rem;
    }
    .list-group-item {
        background-color: transparent;
        border-color: rgba(0,0,0,.075);
    }
    .form-label {
        font-weight: 500;
        color: #6c757d;
    }
    .card.main-form-card {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.1);
    }
    .card.summary-card {
        border: 1px solid #e9ecef;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.05);
    }
</style>
@endpush

{{-- Judul Halaman --}}
<div class="page-title light-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Formulir Penyewaan</h1>
        <nav class="breadcrumbs">
            <ol>
                <li><a href="{{ route('beranda') }}">Home</a></li>
                <li class="current">Pemesanan</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Bagian Form Pemesanan --}}
<div class="container py-5">
    
    {{-- BAGIAN BARU UNTUK MENAMPILKAN ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5 class="alert-heading">Terjadi Kesalahan!</h5>
            <p>Harap periksa kembali isian form Anda:</p>
            <hr>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <form action="{{ route('pesanan.store') }}" method="POST" id="bookingForm">
        @csrf
        <input type="hidden" name="mobil_id" value="{{ $mobil->mobil_id }}">
        
        <div class="row g-4 g-lg-5">

            {{-- Kolom Kiri: Form Input Utama --}}
            <div class="col-lg-7">
                <div class="card main-form-card rounded-4">
                    <div class="card-body p-4 p-lg-5">
                        
                        {{-- 1. Detail Penyewa --}}
                        <div class="mb-4">
                            <h4 class="mb-3">Detail Penyewa</h4>
                            <div class="mb-3">
                                <label for="nama_penyewa" class="form-label">Nama</label>
                                <input type="text" id="nama_penyewa" class="form-control-plaintext" value="{{ Auth::user()->nama }}" readonly>
                            </div>
                        </div>

                        <hr class="my-4">

                        {{-- 2. Jadwal Sewa --}}
                        <div class="mb-4">
                            <h4 class="mb-3">Jadwal Sewa</h4>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="tanggal_sewa" class="form-label">Tanggal Sewa</label>
                                    <input type="date" class="form-control form-control-lg" id="tanggal_sewa" name="tanggal_sewa" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                                    <input type="date" class="form-control form-control-lg" id="tanggal_kembali" name="tanggal_kembali" required disabled>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-between align-items-center mt-5">
                            <a href="{{ url()->previous() }}" class="btn btn-link text-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg" id="bayarBtn" style="display: none;">
                                Lanjutkan ke Pembayaran<i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Rincian Pesanan --}}
            <div class="col-lg-5">
                <div class="card summary-card rounded-4">
                    <div class="card-header bg-light border-0 py-3">
                        <h5 class="mb-0">Rincian Pesanan</h5>
                    </div>
                    <div class="card-body p-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-muted">Jenis Mobil</span>
                                <strong class="text-dark">{{ $mobil->jenis_mobil }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-muted">No. Polisi</span>
                                <span class="badge bg-dark">{{ $mobil->nopolisi }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-muted">Harga / Hari</span>
                                <strong class="text-dark">Rp. {{ number_format($mobil->harga, 0, ',', '.') }}</strong>
                                <input type="hidden" id="harga_per_hari" value="{{ $mobil->harga }}">
                            </li>
                        </ul>

                        {{-- Tombol Hitung --}}
                        <div class="d-grid my-4">
                            <button type="button" class="btn btn-dark" id="hitungBtn"><i class="bi bi-calculator me-2"></i>Hitung Total Biaya</button>
                        </div>

                        {{-- Hasil Perhitungan (Awalnya tersembunyi) --}}
                        <div id="hasilPerhitungan" style="display: none;">
                            <hr>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted">Durasi Sewa</span>
                                    <strong id="durasi_sewa">0 Hari</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 fs-5">
                                    <strong>Total Harga</strong>
                                    <strong id="total_harga" class="text-primary">Rp. 0</strong>
                                </li>
                            </ul>
                            <input type="hidden" name="total_harga_input" id="total_harga_input">
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hitungBtn = document.getElementById('hitungBtn');
        const tanggalSewaEl = document.getElementById('tanggal_sewa');
        const tanggalKembaliEl = document.getElementById('tanggal_kembali');
        const hargaPerHari = parseFloat(document.getElementById('harga_per_hari').value);

        const hasilPerhitunganEl = document.getElementById('hasilPerhitungan');
        const durasiSewaEl = document.getElementById('durasi_sewa');
        const totalHargaEl = document.getElementById('total_harga');
        const totalHargaInputEl = document.getElementById('total_harga_input');
        const bayarBtn = document.getElementById('bayarBtn');

        function resetHasil() {
            hasilPerhitunganEl.style.display = 'none';
            bayarBtn.style.display = 'none';
        }

        const today = new Date().toISOString().split('T')[0];
        tanggalSewaEl.setAttribute('min', today);

        function handleDateChange() {
            resetHasil();
            if (tanggalSewaEl.value) {
                let minReturnDate = new Date(tanggalSewaEl.value);
                minReturnDate.setDate(minReturnDate.getDate() + 1); 
                tanggalKembaliEl.setAttribute('min', minReturnDate.toISOString().split('T')[0]);
                tanggalKembaliEl.disabled = false;
            } else {
                tanggalKembaliEl.disabled = true;
                tanggalKembaliEl.value = '';
            }
        }
        
        tanggalSewaEl.addEventListener('change', handleDateChange);
        tanggalKembaliEl.addEventListener('change', resetHasil);

        hitungBtn.addEventListener('click', function() {
            const tanggalSewa = new Date(tanggalSewaEl.value);
            const tanggalKembali = new Date(tanggalKembaliEl.value);

            if (!tanggalSewaEl.value || !tanggalKembaliEl.value) {
                alert('Silakan pilih tanggal sewa dan tanggal kembali.');
                return;
            }

            if (tanggalKembali <= tanggalSewa) {
                alert('Tanggal kembali harus setelah tanggal sewa.');
                resetHasil();
                return;
            }

            const selisihWaktu = tanggalKembali.getTime() - tanggalSewa.getTime();
            const durasiHari = Math.ceil(selisihWaktu / (1000 * 3600 * 24));
            
            if (durasiHari > 0) {
                const totalHarga = durasiHari * hargaPerHari;
                const formatter = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                });

                durasiSewaEl.textContent = `${durasiHari} Hari`;
                totalHargaEl.textContent = formatter.format(totalHarga);
                totalHargaInputEl.value = totalHarga;
                
                hasilPerhitunganEl.style.display = 'block';
                bayarBtn.style.display = 'block'; // Menampilkan tombol bayar
            } else {
                resetHasil();
            }
        });
    });
</script>

@endsection
