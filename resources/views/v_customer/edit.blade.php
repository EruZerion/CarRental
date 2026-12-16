@extends('v_layouts.app')

@section('content')

<!-- Page Title -->
<div class="page-title light-background">
  <div class="container d-lg-flex justify-content-between align-items-center">
    <h1 class="mb-2 mb-lg-0">{{ $judul }}</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="current">Akun</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Account Section -->
<section id="account" class="account section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <!-- Flash Messages -->
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>{{ session('success') }}</strong>
    </div>
    @endif

    @if(session()->has('msgError'))
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>{{ session('msgError') }}</strong>
    </div>
    @endif

    <!-- Mobile Menu -->
    <div class="mobile-menu d-lg-none mb-4">
      <button class="mobile-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#profileMenu">
        <i class="bi bi-grid"></i>
        <span>Menu</span>
      </button>
    </div>

    <div class="row g-4">
      <!-- Sidebar -->
      <div class="col-lg-3">
        <div class="profile-menu collapse d-lg-block" id="profileMenu">
          <!-- User Info -->
          <div class="user-info" data-aos="fade-right">
            <div class="user-avatar">
              @if ($edit->user->foto)
              <img src="{{ asset('storage/img-customer/' . $edit->user->foto) }}" alt="Profile" loading="lazy">
              @else
              <img src="{{ asset('storage/img-user/img-default.jpg') }}" alt="Profile" loading="lazy">
              @endif
              <span class="status-badge"><i class="bi bi-shield-check"></i></span>
            </div>
            <h4>{{ Auth::user()->nama }}</h4>
            <div class="user-status">
              <i class="bi bi-award"></i>
              <span>Premium Member</span>
            </div>
          </div>

          <!-- Menu -->
          <nav class="menu-nav">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#settings">
                  <i class="bi bi-gear"></i>
                  <span>Account Settings</span>
                </a>
              </li>
            </ul>

            <div class="menu-footer">
              <a href="#" class="help-link">
                <i class="bi bi-question-circle"></i>
                <span>Help Center</span>
              </a>
              <a href="#" class="btn btn-outline-primary w-100" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">Keluar</a>
              <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
              </form>
            </div>
          </nav>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-lg-9">
        <div class="content-area">
          <div class="tab-content">
            <div class="tab-pane fade show active" id="settings">
              <div class="section-header" data-aos="fade-up">
                <h2>Account Settings</h2>
              </div>

              <!--  SINGLE FORM -->
              <form action="{{ route('customer.updateakun', $edit->user->id) }}" method="POST" enctype="multipart/form-data" class="settings-form">
                @csrf
                @method('PUT')

                <div class="settings-content">
                  <div class="settings-section" data-aos="fade-up">
                    <h3>Informasi pribadi</h3>
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label for="firstName" class="form-label">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $edit->user->nama) }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan Nama">
                        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
                      </div>

                      <div class="col-md-6">
                        <label for="kodepos" class="form-label">Kode Pos</label>
                        <input type="text" name="pos" value="{{ old('pos', $edit->pos) }}" class="form-control @error('pos') is-invalid @enderror" placeholder="Masukkan Kode Pos">
                        @error('pos')<span class="invalid-feedback">{{ $message }}</span>@enderror
                      </div>

                      <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $edit->user->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email">
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                      </div>

                      <div class="col-md-6">
                        <label for="hp" class="form-label">Nomor HP</label>
                        <input type="text" name="hp" onkeypress="return hanyaAngka(event)" value="{{ old('hp', $edit->user->hp) }}" class="form-control @error('hp') is-invalid @enderror" placeholder="Masukkan Nomor HP">
                        @error('hp')<span class="invalid-feedback">{{ $message }}</span>@enderror
                      </div>

                      <div class="col-md-6">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" placeholder="Masukkan Alamat">{{ old('alamat', $edit->alamat) }}</textarea>
                        @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                      </div>

                      <div class="col-md-6">
                        <label for="foto" class="form-label">Ubah Foto Profil</label>
                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto()">
                        @error('foto')<span class="invalid-feedback">{{ $message }}</span>@enderror
                      </div>
                    </div>

                    <div class="form-buttons mt-3">
                      <button type="submit" class="btn btn-primary">Simpan</button>
                      <a href="{{ route('beranda') }}">
                                <button type="button" class="btn btn-primary">Kembali</button>
                            </a>
                    </div>
                  </div>
                </div>
              </form>
              <!-- END SINGLE FORM -->

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
