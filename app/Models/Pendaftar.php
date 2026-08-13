<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    use HasFactory;

    // Mengizinkan kolom-kolom ini diisi data dari form
    protected $fillable = [
        'nama_lengkap',
        'angkatan',
        'jurusan',
        'no_whatsapp',
        'divisi',
        'akun_instagram',
        'link_karya',
        'catatan_pewawancara',
        'status_seleksi',
        'pewawancara',
        'grade'
        ];
}
