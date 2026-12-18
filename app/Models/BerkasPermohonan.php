<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BerkasPermohonan extends Model
{
    protected $table = 'berkas_permohonan'; // Sesuaikan jika nama tabel Anda berbeda

    // Tambahkan baris ini agar kolom bisa disimpan/diperbarui
    protected $guarded = ['id'];

    public function penugasan()
    {
        return $this->hasOne(PenugasanUkur::class, 'berkas_id');
    }

    public function bidangTanah()
    {
        return $this->hasMany(BidangTanah::class, 'berkas_id');
    }
}
