@extends('backend.v_layouts.kai') 
@section('content') 
<!-- contentAwal --> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>percobaan</title>
    <style>
        /* Tambahkan gaya umum untuk tabel */
        .table th, 
        .table td {
            vertical-align: middle; /* Posisi konten rata tengah vertikal */
            text-align: center;     /* Posisi konten rata tengah horizontal */
            white-space: nowrap;    /* Mencegah teks melar ke bawah */
            font-size: 14px;        /* Ukuran font */
        }
        
        .table img {
            border: 1px solid #ddd; /* Border tipis di gambar */
            border-radius: 4px;     /* Membuat sudut gambar melengkung */
            max-width: 100px;       /* Maksimal lebar gambar */
            height: auto;           /* Tinggi gambar menyesuaikan */
        }
        
        /* Tambahkan jarak antar tombol di kolom Aksi */
        .table .btn {
            margin-right: 5px;  /* Memberi jarak antar tombol */
            font-size: 12px;    /* Ukuran font lebih kecil */
            padding: 5px 10px;  /* Ukuran padding tombol */
        }
        
        /* Membuat tombol presisi dengan ukuran seragam */
        .btn-sm {
            display: inline-flex;  /* Menjadikan tombol sejajar */
            align-items: center;   /* Posisi ikon dan teks sejajar */
            justify-content: center;
        }
        
        /* Mengubah warna tombol agar lebih menarik */
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        
        /* Hover efek untuk tombol */
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        
        /* Untuk tampilan responsif */
        .table-responsive {
            overflow-x: auto;
        }
        </style>
        
</head>
<body>
    <div class="row"> 
        <div class="col-12"> 
           
            <div class="card"> 
                <div class="card-body"> 
                    <h5 class="card-title"> {{$judul}} </h5> 
                    <a href="{{ route('backend.mobil.create') }}"> 
                        <button type="button" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jenis Mobil</button> 
                    </a> 
                    <p></p>
                    <div class="table-responsive"> 
                        <table id="zero_config" class="table table-striped table-bordered"> 
                            <thead> 
                                <tr> 
                                    <th>No</th> 
                                    <th>Merk Mobil</th>
                                    <th>Status</th>
                                    <th>Jenis Mobil</th> 
                                    {{-- <th>Detail</th>  --}}
                                    <th>Harga Sewa</th> 
                                    <th>Foto</th>
                                    <th>No Polisi</th>
                                    <th>Denda Keterlambatan</th>
                                    <th>Aksi</th>                                
                                </tr> 
                            </thead> 
     
                            <tbody> 
                                @foreach ($index as $row) 
                                <tr> 
                                    <td> {{ $loop->iteration }}</td> 
                                    <td> {{ $row->merk->merk_mobil }} </td> 
                                    <td> 
                                        @if ($row->status ==1) 
                                        <span class="badge badge-success"></i> 
                                            Tersedia</span> 
                                        @elseif($row->status ==0) 
                                        <span class="badge badge-secondary"></i> 
                                            Tidak Tersedia</span> 
                                        @endif 
                                    </td> 
                                    <td> {{ $row->jenis_mobil }} </td> 
                                    {{-- <td> {{ $row->detail }} </td>  --}}
                                    <td> Rp. {{ number_format($row->harga, 0, ',', '.') }} /Hari </td> 
                                    <td> 
                                        <!-- Menampilkan Foto Mobil -->
                                        <img src="{{ asset('storage/img-mobil/' . $row->foto) }}" alt="Foto Mobil" class="img-thumbnail" width="100" height="auto">
                                    </td>
                                        <td>{{ $row->nopolisi }}</td>
                                        {{-- Fungsi strip_tags() digunakan untuk menghapus semua tag HTML dari teks. --}}
                                        <td> Rp. {{ number_format($row->total_denda, 0, ',', '.') }} /Jam </td> 
                                    <td> 
                                        <a href="{{ route('backend.mobil.edit', $row->mobil_id) }}" class="btn btn-primary btn-sm mb-1">
                                            <i class="far fa-edit"></i> Ubah
                                        </a>
                                        <form method="POST" action="{{ route('backend.mobil.destroy', $row->mobil_id) }}" style="display: inline;">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm mb-1 show_confirm" data-konf-delete="{{ $row->jenis_mobil }}">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td> 
                                </tr> 
                                @endforeach 
                            </tbody> 
                        </table> 
                    </div> 
     
                </div> 
            </div> 
        </div> 
    </div> 
     
    <!-- contentAkhir --> 
    @endsection 
</body>
</html>
 
