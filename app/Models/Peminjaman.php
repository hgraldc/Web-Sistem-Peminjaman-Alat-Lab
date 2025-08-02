<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'mahasiswa_id',
        'alat_id',
        'jumlah',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
        'bukti_dokumen',
        'keperluan',
        'lampiran',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
    
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
    
}
