<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class OrderDetail extends Model
{
    use HasFactory;

    // Nama tabel sudah benar karena menggunakan konvensi Laravel (order_details)
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'unit_price',
        'total',
    ];

    /**
     * Relasi: Setiap detail milik satu Order.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi: Setiap detail merujuk pada satu Product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
