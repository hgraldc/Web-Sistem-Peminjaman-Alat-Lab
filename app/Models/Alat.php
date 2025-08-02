<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Alat extends Model
{
    protected $table = 'alats';

    protected $fillable = ['nama', 'jenis', 'jumlah', 'deskripsi', 'gambar'];

    protected $appends = ['gambar_url'];

    public function getGambarUrlAttribute()
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}