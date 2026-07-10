<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\OrderDetail;

class Order extends Model
{
    protected $fillable = [

        'kode_order',

        'user_id',

        'jenis_pesanan',

        'nama_penerima',

        'email',

        'no_hp',

        'alamat',

        'kota',

        'provinsi',

        'kode_pos',

        'metode_pembayaran',

        'subtotal',

        'ongkir',

        'total_harga',

        'status',

        'catatan',

    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}