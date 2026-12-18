<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BidangTanah extends Model
{
    protected $table = 'bidang_tanah';
    protected $guarded = ['id'];

    public function berkas(): BelongsTo
    {
        return $this->belongsTo(BerkasPermohonan::class, 'berkas_id');
    }
}
