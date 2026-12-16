@extends('backend.v_layouts.kai')
@section('content')
<!-- contentAwal -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Penyewa</title>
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
                <a href="{{ route('backend.penyewa.create') }}">
                    <button type="button" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Penyewa</button>
                    </a>
                    <p></p>
                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Penyewa</th>
                                <th>Email</th>
                                <th>No Telp</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th>No Identitas</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
    
                        <tbody>
                            @foreach ($index as $row)
                            <tr>
                            <td> {{ $loop->iteration }} </td>
                            <td> {{$row->nama}} </td>
                            <td> {{$row->email}} </td>
                            <td> {{ $row->telepon }}</td>
                            <td> {{ $row->alamat }}</td>
                            <td>
                                @if ($row->status == 1)
                                <span class="badge badge-success"></i>
                                    Aktif</span>
                                @elseif($row->status == 0)
                                <span class="badge badge-secondary"></i>
                                    NonAktif</span>
                                @endif
                            </td>
                            <td> {{ $row->nomor_identitas }}</td>
                            <td> <!-- Menampilkan Foto identitas -->
                                <img src="{{ asset('storage/img-foto/' . $row->foto) }}" alt="Foto identitas" width="100" height="auto">
                            </td>
                            <td>
                                <a href="{{ route('backend.penyewa.edit', $row->penyewa_id) }}" title="Ubah Data">
                                    <button type="button"  class="btn btn-primary btn-sm mb-1">
                                            <i class="far fa-edit"></i> Ubah</button>
                                </a>
                                {{-- <a href="{{ route('backend.penyewa.show', $row->id) }}" title="Ubah Data">
                                    <button type="button" class="btn btn-warning btn-sm"><i class="fas fa-plus"></i> Gambar</button> 
                                </a> --}}
    
                                <form method="POST" action="{{ route('backend.penyewa.destroy', $row->penyewa_id) }}" style="display: inline-block;">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama }}"  title='Hapus Data'> 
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


                       























