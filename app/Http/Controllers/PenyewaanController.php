<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Merk;
use App\Models\User;
use App\Models\Mobil;
use App\Models\Penyewa;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenyewaanController extends Controller
{
    // ===================================================================
    // == BAGIAN UNTUK BACKEND (ADMIN PANEL) ==
    // ===================================================================

    /**
     * Display a listing of the resource for backend.
     */
    public function index()
    {
        $penyewaan = Penyewaan::with(['user', 'mobil', 'penyewa'])->orderBy('updated_at', 'desc')->get(); 
        return view('backend.v_penyewaan.index', [ 
            'judul' => 'Data Penyewaan', 
            'index' => $penyewaan 
        ]); 
    }

    /**
     * Show the form for generating penyewaan reports.
     */
    public function form()
    {
        return view('backend.v_penyewaan.form', [
            'judul' => 'Laporan Penyewaan',
        ]);
    }

    /**
     * Generate and display the penyewaan report based on date range.
     * This method will be used for 'backend.laporan.cetakpenyewaan' route.
     */
    /**
     * Generate and display the penyewaan report based on date range.
     * This method will be used for 'backend.laporan.cetakpenyewaan' route.
     */
    public function cetakPenyewaan(Request $request)
    {
        // Menambahkan aturan validasi seperti di cetakPenyewa referensi
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_awal.required' => 'Tanggal Awal harus diisi.',
            'tanggal_akhir.required' => 'Tanggal Akhir harus diisi.',
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.',
        ]);

        $tanggalAwal = Carbon::parse($request->input('tanggal_awal'))->startOfDay();
        $tanggalAkhir = Carbon::parse($request->input('tanggal_akhir'))->endOfDay();

        // Mengambil data penyewaan (mirip dengan cetakPenyewa, tapi untuk model Penyewaan)
        $query = Penyewaan::with(['user', 'mobil', 'penyewa']) // Eager load relasi yang diperlukan
                          ->whereBetween('sewa', [$tanggalAwal, $tanggalAkhir]) // Filter berdasarkan tanggal sewa
                          ->orderBy('sewa', 'asc'); // Urutkan berdasarkan tanggal sewa

        $penyewaan = $query->get();

        // Hitung total keseluruhan (opsional, untuk ringkasan laporan)
        $grandTotalHarga = $penyewaan->sum('total_harga');
        $grandTotalDenda = $penyewaan->sum('total_denda');


        // Mengembalikan view laporan (sesuai dengan referensi Anda)
        // Pastikan Anda sudah membuat file ini: resources/views/backend/v_penyewaan/cetak.blade.php
        return view('backend.v_penyewaan.cetak', [
            'judul' => 'Laporan Penyewaan',
            'tanggalAwal' => $tanggalAwal->format('d M Y'), // Format tanggal untuk tampilan
            'tanggalAkhir' => $tanggalAkhir->format('d M Y'), // Format tanggal untuk tampilan
            'cetak' => $penyewaan, // Gunakan nama variabel 'cetak' seperti referensi
            'grandTotalHarga' => $grandTotalHarga,
            'grandTotalDenda' => $grandTotalDenda,
        ]);

        // Jika nanti Anda ingin mengunduh sebagai PDF, Anda bisa menggunakan baris ini:
        /*
        $pdf = Pdf::loadView('backend.v_penyewaan.cetak', [
            'judul' => 'Laporan Penyewaan',
            'tanggalAwal' => $tanggalAwal->format('d M Y'),
            'tanggalAkhir' => $tanggalAkhir->format('d M Y'),
            'cetak' => $penyewaan,
            'grandTotalHarga' => $grandTotalHarga,
            'grandTotalDenda' => $grandTotalDenda,
        ]);
        return $pdf->download('laporan-penyewaan-' . $tanggalAwal->format('Ymd') . '-' . $tanggalAkhir->format('Ymd') . '.pdf');
        */
    }

    /**
     * Show the form for creating a new resource for backend.
     */
    public function create()
    {
        $user = User::orderBy('nama', 'asc')->get(); 
        $penyewa = Penyewa::orderBy('nama', 'asc')->get(); 
        $merk = Merk::orderBy('merk_mobil', 'asc')->get(); 
        $mobil = Mobil::orderBy('jenis_mobil', 'asc')->get(); 
        return view('backend.v_penyewaan.create', [ 
            'judul' => 'Tambah Penyewaan', 
            'user' => $user,
            'penyewa' => $penyewa,
            'merk' => $merk,
            'mobil' => $mobil
        ]); 
    }

    /**
     * Store a newly created resource in storage for backend.
     */
    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id' => 'required',
            'mobil_id' => 'required',
            'sewa' => 'required|date',
            'kembali' => 'required|date|after_or_equal:sewa',
            'hari_terlambat' => 'required|numeric'
        ]);

        $mobil = Mobil::findOrFail($request->mobil_id);
        $harga_per_hari = $mobil->harga;
        $sewa_date = Carbon::parse($request->sewa);
        $kembali_date = Carbon::parse($request->kembali);
        $lama_sewa = $sewa_date->diffInDays($kembali_date) ?: 1;
        
        $total_harga = $lama_sewa * $harga_per_hari;
        $total_denda = $request->hari_terlambat * $mobil->total_denda;
        $total_harga_denda = $total_harga + $total_denda;

        Penyewaan::create([
            'user_id' => $request->user_id,
            'penyewa_id' => $request->penyewa_id,
            'mobil_id' => $request->mobil_id,
            'sewa' => $request->sewa,
            'kembali' => $request->kembali,
            'harga' => $harga_per_hari,
            'lama_sewa' => $lama_sewa,
            'total_denda' => $total_denda,
            'total_harga' => $total_harga_denda,
        ]);

        return redirect()->route('backend.penyewaan.index')->with('success', 'Penyewaan berhasil ditambahkan!');
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Pastikan relasi 'mobil' dimuat (eager loaded) agar bisa mengakses harga dan denda mobil
        $penyewaan = Penyewaan::with('mobil')->findOrFail($id);
        $user = User::orderBy('nama', 'asc')->get();
        $penyewa = Penyewa::orderBy('nama', 'asc')->get();
        $merk = Merk::orderBy('merk_mobil', 'asc')->get();
        $mobil = Mobil::orderBy('jenis_mobil', 'asc')->get();

        // --- Mulai: Tambahkan perhitungan variabel-variabel ini di sini ---
        $sewaDate = Carbon::parse($penyewaan->sewa);
        $kembaliDate = Carbon::parse($penyewaan->kembali);

        // Hitung durasi sewa, minimal 1 hari
        $lama_sewa = $sewaDate->diffInDays($kembaliDate);
        if ($lama_sewa < 1) {
            $lama_sewa = 1;
        }

        // Ambil harga per hari dari mobil yang disewa
        // Perhatikan: $penyewaan->mobil harus sudah dimuat (eager loaded)
        $harga_per_hari = $penyewaan->mobil->harga;

        // Hitung total harga sewa
        $totalHarga = $lama_sewa * $harga_per_hari;

        // Hitung total denda
        // Asumsi: $penyewaan->total_denda sudah menyimpan total denda yang dihitung sebelumnya
        // atau jika ingin menghitung ulang berdasarkan hari_terlambat dari $penyewaan
        // dan denda harian dari mobil, maka bisa:
        // $totalDenda = ($penyewaan->hari_terlambat ?? 0) * $penyewaan->mobil->total_denda;
        // Untuk saat ini, kita asumsikan $penyewaan->total_denda sudah benar dari DB.
        $totalDenda = $penyewaan->total_denda;
        // --- Selesai: Perhitungan variabel ---

        return view('backend.v_penyewaan.edit', [
            'judul' => 'Ubah Penyewaan',
            'edit' => $penyewaan,
            'user' => $user,
            'penyewa' => $penyewa,
            'merk' => $merk,
            'mobil' => $mobil,
            'totalHarga' => $totalHarga, // Sekarang $totalHarga sudah didefinisikan!
            'totalDenda' => $totalDenda, // Sekarang $totalDenda sudah didefinisikan!
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penyewaan = Penyewaan::findOrFail($id);
        $validatedData = $request->validate([
            'penyewa_id' => 'required',
            'mobil_id' => 'required', 
            'sewa' => 'required|date', 
            'kembali' => 'required|date|after_or_equal:sewa',
            'hari_terlambat' => 'required|numeric'
        ]);

        $mobil = Mobil::find($request->mobil_id);
        $sewaDate = Carbon::parse($request->sewa);
        $kembaliDate = Carbon::parse($request->kembali);
        $diffInDays = $sewaDate->diffInDays($kembaliDate) ?: 1;
        $totalHarga = $mobil->harga * $diffInDays; // Gunakan harga dari mobil, bukan request
        $totalDenda = $request->hari_terlambat * $mobil->total_denda;

        $penyewaan->update(array_merge($validatedData, [
            'total_harga' => $totalHarga + $totalDenda,
            'total_denda' => $totalDenda,
        ]));

        return redirect()->route('backend.penyewaan.index')->with('success', 'Data berhasil diperbaharui'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penyewaan = Penyewaan::findOrFail($id);
        $penyewaan->delete(); 
        return redirect()->route('backend.penyewaan.index')->with('success', 'Data berhasil dihapus'); 
    }
    
    public function showSewaForm($mobil_id)
    {
        $mobil = Mobil::findOrFail($mobil_id);
        
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Anda harus login untuk dapat menyewa mobil.');
        }

        return view('v_penyewaan.form', [ // Pastikan path view ini benar
            'judul' => 'Formulir Pemesanan',
            'mobil' => $mobil
        ]);
    }

    /**
     * Menyimpan data pesanan baru dan mengarahkan ke pembayaran.
     * Method ini untuk rute: POST /pesanan/store
     */
    /**
     * Menyimpan data pesanan baru dan mengarahkan ke pembayaran.
     * VERSI DENGAN LOGIKA PENCARIAN PENYEWA YANG BENAR.
     */
    public function storeSewa(Request $request)
    {
        // 1. Validasi data yang masuk dari form
        $request->validate([
            'mobil_id' => 'required|exists:mobil,mobil_id',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
        ]);

        $mobil = Mobil::find($request->mobil_id);
        $user = Auth::user();
        $penyewa = Penyewa::firstOrCreate(
            ['nama' => $user->nama], // Kunci untuk mencari
            [
                'alamat' => $user->alamat ?? 'Alamat belum diisi',
                'telepon' => $user->telepon ?? '000000000',
                'ktp' => $user->ktp ?? 'default.jpg',
            ]
        );
        
        $tanggalSewa = Carbon::parse($request->tanggal_sewa);
        $tanggalKembali = Carbon::parse($request->tanggal_kembali);
        $durasiHari = $tanggalKembali->diffInDays($tanggalSewa) ?: 1;
        $totalHargaServer = $durasiHari * $mobil->harga;
        $penyewaan = Penyewaan::create([
            'user_id' => $user->id,
            'penyewa_id' => $penyewa->penyewa_id,
            'mobil_id' => $request->mobil_id,
            'sewa' => $request->tanggal_sewa,
            'kembali' => $request->tanggal_kembali,
            'total_harga' => $totalHargaServer,
            'harga' => $mobil->harga,
            'lama_sewa' => $durasiHari,
            'status' => 'Menunggu Pembayaran',
            'total_denda' => 0,
        ]);

        return redirect()->route('pembayaran.show', ['penyewaan_id' => $penyewaan->penyewaan_id])
                         ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran.');
    }

    /**
     * Menyiapkan data dan menampilkan halaman pembayaran.
     * Method ini untuk rute: GET /pembayaran/{penyewaan_id}
     */
    /**
     * Menyiapkan dan menampilkan halaman pembayaran.
     */
    public function showPembayaran($penyewaan_id)
    {
        $penyewaan = Penyewaan::with(['user', 'mobil'])->findOrFail($penyewaan_id);

        // Keamanan: Pastikan hanya user yang bersangkutan yang bisa melihat halaman pembayaran
        if ($penyewaan->user_id !== Auth::id()) {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // --- PERBAIKAN: Cek apakah relasi 'user' berhasil dimuat ---
        $customer = $penyewaan->user;
        // Jika relasi gagal (misalnya karena data lama atau relasi salah),
        // gunakan user yang sedang login sebagai fallback.
        if (!$customer) {
            $customer = Auth::user();
        }
        // Jika user masih tidak ada (seharusnya tidak mungkin karena ada middleware auth),
        // redirect dengan error.
        if (!$customer) {
            return redirect()->route('beranda')->with('error', 'Tidak dapat menemukan data pelanggan.');
        }
        // --- AKHIR PERBAIKAN ---

        // Konfigurasi Midtrans
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
        
        $durasiSewa = Carbon::parse($penyewaan->sewa)->diffInDays(Carbon::parse($penyewaan->kembali)) ?: 1;

        // Siapkan parameter untuk Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => 'SEWA-' . $penyewaan->penyewaan_id . '-' . time(),
                'gross_amount' => $penyewaan->total_harga,
            ],
            'item_details' => [[
                'id' => $penyewaan->mobil->mobil_id,
                'price' => $penyewaan->mobil->harga,
                'quantity' => $durasiSewa,
                'name' => 'Sewa ' . $penyewaan->mobil->jenis_mobil . ' (' . $durasiSewa . ' hari)',
            ]],
            'customer_details' => [
                'first_name' => $customer->nama, // <-- Gunakan variabel $customer yang sudah aman
                'email' => $customer->email, // <-- Gunakan variabel $customer yang sudah aman
            ],
        ];

        // Dapatkan Snap Token dari Midtrans
        $snapToken = \Midtrans\Snap::getSnapToken($params);

        // Tampilkan halaman pembayaran dengan data yang diperlukan
        return view('v_penyewaan.pembayaran', [
            'judul' => 'Konfirmasi Pembayaran',
            'penyewaan' => $penyewaan,
            'snapToken' => $snapToken
        ]);
    }

    /**
     * Menampilkan halaman wishlist dari session.
     */
    public function wishlist()
    {
        $wishlist = session()->get('wishlist', []);
        return view('v_penyewaan.wishlist', [
            'judul' => 'Wishlist Mobil',
            'wishlist' => $wishlist
        ]);
    }

    /**
     * Menambahkan mobil ke wishlist di dalam session.
     */
    public function tambahWishlist(Request $request)
    {
        $request->validate(['mobil_id' => 'required|exists:mobil,mobil_id']);
        $mobil_id = $request->input('mobil_id');
        $mobil = Mobil::findOrFail($mobil_id);
        
        $wishlist = session()->get('wishlist', []);
        if(isset($wishlist[$mobil_id])) {
            return redirect()->back()->with('info', 'Mobil ini sudah ada di wishlist Anda.');
        }

        $wishlist[$mobil_id] = [
            "jenis_mobil" => $mobil->jenis_mobil,
            "harga" => $mobil->harga,
            "foto" => $mobil->foto,
            "nopolisi" => $mobil->nopolisi
        ];
        session()->put('wishlist', $wishlist);

        return redirect()->back()->with('success', 'Mobil berhasil ditambahkan ke wishlist!');
    }

    /**
     * Menghapus mobil dari wishlist di dalam session.
     */
    public function hapusWishlist($mobil_id)
    {
        $wishlist = session()->get('wishlist', []);
        if(isset($wishlist[$mobil_id])) {
            unset($wishlist[$mobil_id]);
            session()->put('wishlist', $wishlist);
        }
        return redirect()->back()->with('success', 'Mobil berhasil dihapus dari wishlist!');
    }

    /**
     * Menampilkan halaman histori penyewaan untuk pengguna yang sedang login.
     */
    public function showHistory()
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Anda harus login untuk melihat histori.');
        }

        // Ambil semua data penyewaan milik pengguna yang login, urutkan dari yang terbaru
        $history = Penyewaan::with('mobil') // Eager load relasi mobil agar efisien
                            ->where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('v_penyewaan.histori', [
            'judul' => 'Histori Penyewaan',
            'list_penyewaan' => $history
        ]);
    }

    /**
     * Menampilkan halaman detail invoice untuk satu penyewaan.
     */
    public function showInvoice($penyewaan_id)
    {
        // Ambil data penyewaan beserta relasi ke user dan mobil
        $penyewaan = Penyewaan::with(['user', 'mobil'])->findOrFail($penyewaan_id);

        // Keamanan: Pastikan hanya pengguna yang bersangkutan yang bisa melihat invoice ini.
        if (Auth::id() !== $penyewaan->user_id) {
            return redirect()->route('penyewaan.histori')->with('error', 'Anda tidak berhak melihat invoice ini.');
        }

        // Kirim data ke view invoice
        return view('v_penyewaan.invoice', [
            'judul' => 'Detail Invoice',
            'penyewaan' => $penyewaan
        ]);
    }
    
}
