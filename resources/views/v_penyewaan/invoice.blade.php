@extends('v_layouts.app')

@section('content')

@push('styles')
<style>
    .invoice-card {
        border: 1px solid #dee2e6;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.05);
    }
    .invoice-header {
        background-color: #f8f9fa;
        border-bottom: 2px solid #343a40;
    }
    .invoice-header h2 {
        font-weight: 700;
        color: #343a40;
    }
    .invoice-details strong {
        display: block;
        color: #495057;
    }
    .invoice-details span {
        color: #6c757d;
    }
    .invoice-table thead {
        background-color: #e9ecef;
    }
    .total-section .list-group-item {
        border: none;
        padding-left: 0;
        padding-right: 0;
    }
    .print-button-container {
        text-align: right;
    }

    /* PERBAIKAN: CSS untuk mode cetak yang lebih andal dan spesifik */
    @media print {
        /* 1. Sembunyikan semua elemen di body secara default */
        body * {
            visibility: hidden;
        }
        
        /* 2. Tampilkan HANYA area invoice dan semua elemen di dalamnya */
        .invoice-container, .invoice-container * {
            visibility: visible;
        }
        
        /* 3. Posisikan area invoice di pojok kiri atas halaman cetak */
        .invoice-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }
        
        /* 4. Hilangkan gaya visual dari kartu yang tidak perlu dicetak */
        .card.invoice-card {
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
        }
        
        /* 5. Pastikan elemen yang tidak diinginkan benar-benar tersembunyi */
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

{{-- Judul Halaman (tidak akan tercetak) --}}
<div class="page-title light-background no-print">
    <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Invoice Pesanan</h1>
        <nav class="breadcrumbs">
            <ol>
                <li><a href="{{ route('beranda') }}">Home</a></li>
                <li><a href="{{ route('penyewaan.histori') }}">Histori</a></li>
                <li class="current">Invoice</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Bagian Invoice --}}
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- Container ini adalah satu-satunya bagian yang akan dicetak --}}
            <div class="invoice-container">
                <div class="card invoice-card rounded-4">
                    <div class="card-body p-4 p-md-5">
                        
                        {{-- Header Invoice --}}
                        <div class="invoice-header pb-4 mb-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0">INVOICE</h2>
                                <p class="mb-0 text-muted">Pesanan #{{ $penyewaan->penyewaan_id }}</p>
                            </div>
                            <div class="text-end">
                                <h4 class="sitename mb-0">R-Cars</h4>
                                <p class="mb-0 text-muted">Jl. Merdeka No. 123, Jakarta</p>
                            </div>
                        </div>

                        {{-- Informasi Penyewa & Tanggal --}}
                        <div class="row mb-4">
                            <div class="col-md-6 invoice-details">
                                <strong class="text-muted">Ditagihkan Kepada:</strong>
                                <p class="fw-bold mb-1">{{ $penyewaan->penyewa?->nama ?? 'Data Penyewa Tidak Ditemukan' }}</p>
                                <p class="mb-1">{{ $penyewaan->penyewa?->alamat ?? 'Alamat belum diisi' }}</p>
                                <p class="mb-0">Telp: {{ $penyewaan->penyewa?->telepon ?? '-' }}</p>
                            </div>
                            <div class="col-md-6 text-md-end invoice-details">
                                <strong class="text-muted">Tanggal & Waktu Invoice:</strong>
                                <p class="mb-1">{{ \Carbon\Carbon::parse($penyewaan->created_at)->isoFormat('D MMMM YYYY, HH:mm') }} WIB</p>
                                <strong class="text-muted mt-3">Status Pembayaran:</strong>
                                <p class="mb-0"><span class="badge bg-success fs-6">Sukses</span></p>
                            </div>
                        </div>

                        {{-- Tabel Rincian --}}
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered invoice-table">
                                <thead class="text-center">
                                    <tr>
                                        <th>Deskripsi</th>
                                        <th>Periode Sewa</th>
                                        <th>Harga Perhari</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <p class="fw-bold mb-0">Sewa Mobil: {{ $penyewaan->mobil?->jenis_mobil ?? 'Mobil Dihapus' }}</p>
                                            <small class="text-muted">{{ $penyewaan->mobil?->nopolisi ?? '-' }}</small>
                                        </td>
                                        <td class="text-center">
                                            {{ \Carbon\Carbon::parse($penyewaan->sewa)->isoFormat('D MMM YY') }} - 
                                            {{ \Carbon\Carbon::parse($penyewaan->kembali)->isoFormat('D MMM YY') }}
                                            <br>
                                            <small>({{ $penyewaan->lama_sewa }} Hari)</small>
                                        </td>
                                        <td class="text-end">Rp. {{ number_format($penyewaan->harga, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp. {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Bagian Total --}}
                        <div class="row justify-content-end">
                            <div class="col-md-5 total-section">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Subtotal</span>
                                        <span>Rp. {{ number_format($penyewaan->total_harga, 0, ',', '.') }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Denda</span>
                                        <span>Rp. {{ number_format($penyewaan->total_denda ?? 0, 0, ',', '.') }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between border-top pt-3">
                                        <strong class="fs-5">Grand Total</strong>
                                        <strong class="fs-5 text-primary">Rp. {{ number_format($penyewaan->total_harga + ($penyewaan->total_denda ?? 0), 0, ',', '.') }}</strong>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- Footer Invoice --}}
                        <div class="mt-5 pt-4 border-top text-center text-muted">
                            <p>Terima kasih telah menggunakan layanan R-Cars.</p>
                            <p class="mb-0">Jika ada pertanyaan mengenai invoice ini, silakan hubungi kami di rcarwp3@gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi (tidak akan tercetak) --}}
            <div class="mt-4 d-flex justify-content-between no-print">
                <a href="{{ route('penyewaan.histori') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Histori
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer me-2"></i>Cetak Invoice
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
