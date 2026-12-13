<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = ['meja_id', 'total', 'status'];

    // Daftar status sesuai alur flowchart
    public const STATUS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'dibayar'             => 'Masuk Dapur',
        'diproses'            => 'Sedang Dibuat',
        'siap'                => 'Siap',
        'diantar'             => 'Sudah Diantar',
    ];

    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }

    public function items()
    {
        return $this->hasMany(PesananItem::class);
    }

    public function getLabelStatusAttribute()
    {
        return self::STATUS[$this->status] ?? $this->status;
    }
}