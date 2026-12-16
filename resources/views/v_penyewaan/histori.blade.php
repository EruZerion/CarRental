@extends('v_layouts.app')

@section('content')

{{-- Judul Halaman --}}
<div class="page-title light-background">
    <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">{{ $judul }}</h1>
        <nav class="breadcrumbs">
            <ol>
                <li><a href="{{ route('beranda') }}">Home</a></li>
                <li class="current">Histori</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Bagian Histori --}}
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            @if($list_penyewaan->isEmpty())
                <div class="text-center py-5">
                    <p>Anda belum memiliki riwayat penyewaan.</p>
                    <a href="{{ route('mobil.all') }}" class="btn btn-primary">Mulai Sewa Mobil Sekarang</a>
                </div>
            @else
                <div class="accordion" id="historyAccordion">
                    @foreach($list_penyewaan as $item)
                        <div class="accordion-item mb-3 border rounded-3">
                            <h2 class="accordion-header" id="heading-{{ $item->penyewaan_id }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->penyewaan_id }}" aria-expanded="false" aria-controls="collapse-{{ $item->penyewaan_id }}">
                                    <div class="d-flex justify-content-between w-100 pe-3">
                                        <span>Pesanan #{{ $item->penyewaan_id }} - {{ \Carbon\Carbon::parse($item->created_at)->isoFormat('D MMMM YYYY') }}</span>
                                        <span>
                                            @php
                                                $statusClass = 'bg-secondary';
                                                if (in_array($item->status, ['Selesai', 'Lunas', 'Dibayar'])) {
                                                    $statusClass = 'bg-success';
                                                } elseif (in_array($item->status, ['Menunggu Pembayaran', 'Pending'])) {
                                                    $statusClass = 'bg-warning text-dark';
                                                } elseif (in_array($item->status, ['Batal', 'Gagal', 'Kadaluarsa'])) {
                                                    $statusClass = 'bg-danger';
                                                }
                                            @endphp
                                            <span class="badge {{ $statusClass }}">{{ $item->status }}</span>
                                        </span>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse-{{ $item->penyewaan_id }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $item->penyewaan_id }}" data-bs-parent="#historyAccordion">
                                <div class="accordion-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span class="text-muted">Mobil</span>
                                            <strong>{{ $item->mobil->jenis_mobil ?? 'Data mobil tidak ditemukan' }}</strong>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span class="text-muted">Tanggal Sewa</span>
                                            <strong>{{ \Carbon\Carbon::parse($item->sewa)->isoFormat('D MMMM YYYY') }}</strong>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span class="text-muted">Tanggal Kembali</span>
                                            <strong>{{ \Carbon\Carbon::parse($item->kembali)->isoFormat('D MMMM YYYY') }}</strong>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span class="text-muted">Total Pembayaran</span>
                                            <strong class="text-primary">Rp. {{ number_format($item->total_harga, 0, ',', '.') }}</strong>
                                        </li>
                                    </ul>
                                    {{-- Tombol untuk melihat detail atau membayar lagi jika statusnya pending --}}
                                    <div class="mt-3 text-end">
                                        @if($item->status == 'Menunggu Pembayaran')
                                            <a href="{{ route('pembayaran.show', $item->penyewaan_id) }}" class="btn btn-sm btn-primary">Lanjutkan Pembayaran</a>
                                        @else
                                            <a href="{{ route('invoice.show', $item->penyewaan_id) }}" class="btn btn-sm btn-outline-dark">Lihat Invoice</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>

@endsection
