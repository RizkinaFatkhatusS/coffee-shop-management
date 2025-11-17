<?php

namespace App\Models;

// app/Models/Order.php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\OrderDetail;
use App\Models\User;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        // ... (data fillable yang sudah ada)
        'user_id',
        'shipping_address',
        'phone_number',
        'payment_method',
        'total_price',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
    
    /**
     * Scope untuk mengambil pesanan di bulan saat ini.
     * Menggunakan fungsi DB::raw('MONTH(created_at)')
     */
    public function scopeThisMonth($query)
    {
        // Mengambil bulan dan tahun saat ini
        $currentMonth = now()->month; 
        $currentYear = now()->year;
        
        // Memfilter data berdasarkan bulan dan tahun
        return $query->whereMonth('created_at', $currentMonth)
                     ->whereYear('created_at', $currentYear);
    }
}