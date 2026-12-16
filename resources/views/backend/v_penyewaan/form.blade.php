@extends('backend.v_layouts.kai') 
@section('content') 
<!-- template --> 
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>laporan</title>
    <style>
        .card {
            background: #f8f9fa; /* Warna background card */
        }
    
        .card-header {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: #fff;
        }
    
        .form-control {
            border-radius: 8px; /* Membuat input lebih melengkung */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }
    
        button.btn {
            border-radius: 50px; /* Tombol lebih modern */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
    
        button.btn:hover {
            background-color: #28a745;
            color: white;
        }
    </style>
    
</head>
<body>
    <div class="row justify-content-center mt-4">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded">
                <div class="card-header bg-primary text-white text-center rounded-top">
                    <h4 class="mb-0">{{ $judul }}</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('backend.laporan.cetakpenyewaan') }}" method="post" target="_blank">
                        @csrf
    
                        <!-- Row untuk Input Tanggal -->
                        <div class="row mb-3">
                            <!-- Tanggal Awal -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_awal" class="font-weight-bold">Tanggal Awal</label>
                                    <input type="date" name="tanggal_awal" value="{{ old('tanggal_awal') }}"
                                        class="form-control @error('tanggal_awal') is-invalid @enderror">
                                    @error('tanggal_awal')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
    
                            <!-- Tanggal Akhir -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_akhir" class="font-weight-bold">Tanggal Akhir</label>
                                    <input type="date" name="tanggal_akhir" value="{{ old('tanggal_akhir') }}"
                                        class="form-control @error('tanggal_akhir') is-invalid @enderror">
                                    @error('tanggal_akhir')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
    
                        <!-- Tombol Aksi -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-print"></i> Cetak Laporan
                            </button>
                        </div>
    
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @endsection
</body>
</html>
