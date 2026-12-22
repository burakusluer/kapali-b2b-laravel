<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'buyer_company_id',
        'seller_company_id',
        'quantity',
        'unit_price',
        'total_amount',
        'status',
        'completed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function buyerCompany(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'buyer_company_id'
        );
    }

    public function sellerCompany(): BelongsTo
    {
        return $this->belongsTo(
            Company::class,
            'seller_company_id'
        );
    }
}
