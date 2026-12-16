@extends('backend.v_layouts.kai')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form action="{{ route('backend.penyewa.update', $edit->penyewa_id) }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf

                    <div class="card-body">
                        <h4 class="card-title"> {{ $judul }} </h4>
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama Penyewa</label>
                                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $edit->nama) }}" placeholder="Masukkan Nama Penyewa">
                                    @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $edit->alamat) }}" placeholder="Masukkan Alamat Penyewa">
                                    @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telepon">Nomor Telepon</label>
                                    <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ old('telepon', $edit->telepon) }}" placeholder="Masukkan Nomor Telepon">
                                    @error('telepon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nomor_identitas">Nomor Identitas</label>
                                    <input type="text" name="nomor_identitas" class="form-control @error('nomor_identitas') is-invalid @enderror" value="{{ old('nomor_identitas', $edit->nomer_identitas) }}" placeholder="Masukkan Nomor Identitas">
                                    @error('nomor_identitas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir', $edit->tanggal_lahir) }}">
                                    @error('tanggal_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    {{-- Kolom email dibuat 'readonly' agar tidak bisa diubah --}}
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $edit->email) }}" readonly>
                                    <small class="form-text text-muted">Email tidak dapat diubah.</small>
                                </div>
                            </div>

                            <!-- Foto KTP -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Foto Identitas</label>
                                        <img class="foto-preview">
                                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"  onchange="previewFoto()">
                                        @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> 

                        </div>
                    </div>

                    <div class="border-top">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary">Perbaharui</button>
                            <a href="{{ route('backend.penyewa.index') }}">
                                <button type="button" class="btn btn-secondary">Kembali</button>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection