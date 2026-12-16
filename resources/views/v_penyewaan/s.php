{{-- @extends('v_layouts.app')

{{-- Section untuk Konten Halaman --}}
@section('content')
<style>
    /* Styling untuk card utama */
    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: none;
        overflow: hidden;
    }

    /* Styling untuk judul card */
    .card-title {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        margin: -24px -24px 30px -24px;
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        border-radius: 20px 20px 0 0;
    }

    /* Styling untuk form group */
    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }

    /* Styling untuk input, select, dll. */
    .form-control {
        width: 100%;
        padding: 15px;
        border: 2px solid #e1e5e9;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }
    
    .form-control:hover:not([readonly]) {
        border-color: #667eea;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
    }

    .form-control[readonly] {
        background-color: #f8f9fa;
        opacity: 0.8;
    }

    /* Styling untuk tombol */
    .btn {
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-primary, .btn-secondary {
        color: white;
        font-size: 1.1rem;
        padding: 18px 40px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }
    
    .btn-secondary {
        background: #6c757d;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }
    
    /* Styling untuk validasi error */
    .is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    /* Lain-lain */
    .border-top {
        border-top: 2px solid #e9ecef !important;
        margin-top: 30px;
        padding-top: 30px;
    }
    
    /* Animasi saat kalkulasi berhasil */
    .animate-success {
        animation: successPulse 0.6s ease-in-out;
    }
    
    @keyframes successPulse {
        0% { background-color: #d4edda; }
        50% { background-color: #c3e6cb; }
        100% { background-color: #f8f9fa; }
    }

    /* Media query untuk layar kecil */
    @media (max-width: 768px) {
        .card-title {
            font-size: 1.8rem;
            padding: 20px;
        }
        .col-md-4 {
            margin-bottom: 15px;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card">
                <form id="formPenyewaan" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h4 class="card-title">{{$judul}}</h4>
                        <div class="row">

                            <!-- Kolom 1: User, Penyewa, Jenis Mobil -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="id">User <span class="text-danger">*</span></label>
                                    <select class="form-control @error('id') is-invalid @enderror" name="id" id="id">
                                        <option value="" selected disabled>-- Pilih User --</option>
                                        @foreach ($user as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                        @endforeach
                                    </select>
                                    @error('id')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="penyewa_id">Penyewa <span class="text-danger">*</span></label>
                                    <select class="form-control @error('penyewa_id') is-invalid @enderror" name="penyewa_id" id="penyewa_id">
                                        <option value="" selected disabled>-- Pilih Penyewa --</option>
                                        @foreach ($penyewa as $k)
                                        <option value="{{ $k->penyewa_id }}">{{ $k->nama }}</option>
                                        @endforeach
                                    </select>
                                    @error('penyewa_id')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="mobil_id">Jenis Mobil <span class="text-danger">*</span></label>
                                    <select class="form-control @error('mobil_id') is-invalid @enderror" name="mobil_id" id="mobil_id">
                                        <option value="" selected disabled>-- Pilih Jenis Mobil --</option>
                                        @foreach ($mobil as $k)
                                        <option value="{{ $k->mobil_id }}" data-harga="{{ $k->harga }}" data-nomor_polisi="{{ $k->nopolisi }}" data-total_denda="{{ $k->total_denda }}">{{ $k->jenis_mobil }}</option>
                                        @endforeach
                                    </select>
                                    @error('mobil_id')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Kolom 2: Tanggal Sewa, Kembali, Keterlambatan -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="sewa">Tanggal Sewa <span class="text-danger">*</span></label>
                                    <input type="date" name="sewa" id="sewa" class="form-control @error('sewa') is-invalid @enderror">
                                    @error('sewa')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kembali">Tanggal Kembali <span class="text-danger">*</span></label>
                                    <input type="date" name="kembali" id="kembali" class="form-control @error('kembali') is-invalid @enderror">
                                    @error('kembali')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="hari_terlambat">Jumlah Hari Keterlambatan</label>
                                    <input type="number" id="hari_terlambat" name="hari_terlambat" class="form-control" value="0" min="0">
                                </div>
                            </div>

                            <!-- Kolom 3: Rincian Harga -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Harga Sewa (per hari)</label>
                                    <input type="text" id="harga_sewa" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Total Harga Sewa</label>
                                    <input type="text" id="total_harga" class="form-control" readonly>
                                </div>
                            </div>
                             <div class="col-md-4">
                                <div class="form-group">
                                    <label>Denda Harian</label>
                                    <input type="text" id="total_denda" class="form-control" readonly>
                                </div>
                            </div>

                            <!-- Kolom 4: Info Mobil & Total Biaya -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>No Polisi</label>
                                    <input type="text" id="no_polisi" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Total Harga + Denda</label>
                                    <input type="text" id="total_harga_denda" name="total_harga_denda" class="form-control" readonly>
                                </div>
                            </div>
                             <div class="col-md-4 align-self-end">
                                <div class="form-group">
                                    <button type="button" id="calculate-btn" class="btn btn-info w-100">Hitung Total</button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="border-top">
                        <div id="alert-area"></div>
                            <div class="card-body text-center">
                                <button type="submit" class="btn btn-primary me-3">Simpan Data</button>
                                <a href="{{ route('beranda') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Section untuk Script --}}
@section('scripts')
<script type="text/javascript">
    $(document).ready(function () {

        // Set minimum date
        const today = new Date().toISOString().split('T')[0];
        $('#sewa').attr('min', today);
        $('#kembali').attr('min', today);

        // Update minimum kembali saat sewa dipilih
        $('#sewa').change(function () {
            const sewaDate = this.value;
            $('#kembali').attr('min', sewaDate);
        });

        // Mobil dipilih
        $('#mobil_id').change(function () {
            let harga = $(this).find(':selected').data('harga')
            let nomor_polisi = $(this).find(':selected').data('nomor_polisi')
            let total_denda = $(this).find(':selected').data('total_denda')

            $('#harga_sewa').val(formatRupiah(harga));
            $('#no_polisi').val(nomor_polisi);
            $('#total_denda').val(formatRupiah(total_denda));
        });

        // Tombol Hitung
        $('.check-all').on('click', function (e) {
            e.preventDefault();
            $(this).html('⏳ Menghitung...').prop('disabled', true);
            setTimeout(() => {
                if (validate()) {
                    calculateTotal();
                    $(this).html('✅ Selesai');
                } else {
                    $(this).html('❌ Error');
                }
                setTimeout(() => {
                    $(this).html('🔍 Hitung Total').prop('disabled', false);
                }, 1500);
            }, 500);
        });

        // Hitung otomatis
        $('#sewa, #kembali, #hari_terlambat').change(function () {
            if ($('#sewa').val() && $('#kembali').val() && $('#harga_sewa').val()) {
                calculateTotal();
            }
        });

        // 🔁 AJAX Submit
        $('#formPenyewaan').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('backend.penyewaan.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                },
                success: function (response) {
                    $('#alert-area').html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            ✅ Data penyewaan berhasil disimpan.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    $('#formPenyewaan')[0].reset();
                    $('#harga_sewa, #total_harga, #total_denda, #no_polisi, #total_harga_denda').val('');
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let message = '<ul>';
                        $.each(errors, function (key, val) {
                            message += `<li>${val[0]}</li>`;
                        });
                        message += '</ul>';
                        $('#alert-area').html(`
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                ❌ ${message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    } else {
                        $('#alert-area').html(`
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                ❌ Terjadi kesalahan saat menyimpan data.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    }
                }
            });
        });

    });

    function validate() {
        let user = $('#id').val() || false
        let penyewa = $('#penyewa_id').val() || false
        let mobil = $('#mobil_id').val() || false
        let sewa = $('#sewa').val() || false
        let kembali = $('#kembali').val() || false

        if (!user) return showAlert('User harus dipilih!', 'warning')
        if (!penyewa) return showAlert('Penyewa harus dipilih!', 'warning')
        if (!mobil) return showAlert('Jenis mobil harus dipilih!', 'warning')
        if (!sewa) return showAlert('Tanggal sewa harus diisi!', 'warning')
        if (!kembali) return showAlert('Tanggal pengembalian harus diisi!', 'warning')
        if (new Date(kembali) < new Date(sewa)) return showAlert('Tanggal kembali tidak boleh sebelum tanggal sewa!', 'error')

        return true
    }

    function calculateTotal() {
        let sewa = $('#sewa').val() || false;
        let kembali = $('#kembali').val() || false;
        let hargaText = $('#harga_sewa').val() || '0';
        let harga = parseInt(hargaText.replace(/[^\d]/g, '')) || 0;
        let keterlambatan = parseInt($('#hari_terlambat').val()) || 0;

        if (sewa && kembali && harga) {
            let sewaDate = new Date(sewa);
            let kembaliDate = new Date(kembali);
            let diffTime = Math.abs(kembaliDate - sewaDate);
            let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            if (diffDays < 1) diffDays = 1;

            let totalHarga = diffDays * harga;
            $('#total_harga').val(formatRupiah(totalHarga));

            let dendaText = $('#total_denda').val() || '0';
            let denda = parseInt(dendaText.replace(/[^\d]/g, '')) || 0;
            let totalDendaKeterlambatan = keterlambatan > 0 ? keterlambatan * denda : 0;

            let totalHargaDenda = totalHarga + totalDendaKeterlambatan;
            $('#total_harga_denda').val(formatRupiah(totalHargaDenda));

            $('#total_harga, #total_harga_denda').addClass('animate-success');
            setTimeout(() => {
                $('#total_harga, #total_harga_denda').removeClass('animate-success');
            }, 1000);
        }
    }

    function formatRupiah(angka) {
        if (!angka) return 'Rp 0';
        let number_string = angka.toString().replace(/[^,\d]/g, '');
        let split = number_string.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return 'Rp ' + rupiah;
    }

    function showAlert(message, type = 'info') {
        let alertClass = type === 'error' ? 'alert-danger' : type === 'warning' ? 'alert-warning' : 'alert-info';
        let icon = type === 'error' ? '❌' : type === 'warning' ? '⚠️' : 'ℹ️';

        $('.custom-alert').remove();

        let alertHtml = `
            <div class="alert ${alertClass} custom-alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                ${icon} ${message}
            </div>
        `;

        $('body').append(alertHtml);

        setTimeout(() => {
            $('.custom-alert').fadeOut();
        }, 3000);
    }
</script>

<style>
    .animate-success {
        animation: successPulse 0.6s ease-in-out;
    }

    @keyframes successPulse {
        0% { background-color: #d4edda; }
        50% { background-color: #c3e6cb; }
        100% { background-color: #f8f9fa; }
    }

    .me-3 {
        margin-right: 1rem;
    }
</style>
@endsection --}}