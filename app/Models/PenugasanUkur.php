<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenugasanUkur extends Model
{
    protected $table = 'penugasan_ukur';
    protected $guarded = ['id'];

    public function berkas(): BelongsTo
    {
        return $this->belongsTo(BerkasPermohonan::class, 'berkas_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}

