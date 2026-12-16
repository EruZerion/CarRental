@extends('backend.v_layouts.kai')
@section('content')
<!-- contentAwal -->

<div class="row">
    <div class="col-12">
    
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"> {{$judul}} </h5>
            <a href="{{ route('backend.user.create') }}">
                <button type="button" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah User</button>
                </a>
                <p></p>
            <div class="table-responsive">
                <table id="zero_config" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($index as $row)
                        <tr>
                        <td> {{ $loop->iteration }} </td>
                        <td> {{$row->nama}} </td>
                        <td> {{$row->email}} </td>
                        <td>
    @if ($row->role == 1)
        <span class="badge badge-success">Super Admin</span>
    @elseif ($row->role == 0)
        <span class="badge badge-primary">Admin</span>
    @elseif ($row->role == 2)
        <span class="badge badge-info">Customer</span>
    @endif
</td>

                        <td>
                            @if ($row->status == 1)
                            <span class="badge badge-success"></i>
                                Aktif</span>
                            @elseif($row->status == 0)
                            <span class="badge badge-secondary"></i>
                                NonAktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('backend.user.edit', $row->id) }}" title="Ubah Data">
                                <button type="button" class="btn btn-primary btn-sm mb-1"><i class="far fa-edit"></i> Ubah</button>
                            </a>

                            <form method="POST" action="{{ route('backend.user.destroy', $row->id) }}" style="display: inline-block;">
                                @method('DELETE')
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama }}" title='Hapus Data'> 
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
                       























