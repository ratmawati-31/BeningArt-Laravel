<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomOrder extends Model
{
    protected $fillable = [

        'user_id',

        'jenis_kaca',

        'panjang',

        'lebar',

        'ketebalan',

        'warna',

        'jenis_aluminium',

        'gambar_desain',

        'catatan',

        'estimasi_harga',

        'status',

    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}