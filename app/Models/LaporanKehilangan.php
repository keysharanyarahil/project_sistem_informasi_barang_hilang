<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanKehilangan extends Model
{
    
    protected $table = 'laporan_kehilangans';

    protected $fillable = [
        'user_id',
        'nama_barang',
        'kategori',
        'lokasi_kehilangan',
        'tanggal_kehilangan',
        'foto',
        'keterangan',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}