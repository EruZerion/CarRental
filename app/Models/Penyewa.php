<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = "penyewa";

    /**
     * Kunci utama (primary key) dari tabel.
     *
     * @var string
     */
    protected $primaryKey = 'penyewa_id';

    /**
     * Menandakan apakah model harus memiliki timestamps (created_at, updated_at).
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * Atribut yang boleh diisi secara massal (mass assignment).
     *
     * @var array
     */
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'alamat',
        'tanggal_lahir',
        'nomor_identitas',
        'foto',
        'status',
    ];

    /**
     * Tipe data asli dari atribut (casting).
     *
     * @var array
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relasi one-to-many dengan model FotoPenyewa.
     */
    public function fotoPenyewa()
    {
        return $this->hasMany(FotoPenyewa::class, 'penyewa_id', 'penyewa_id');
    }
}
