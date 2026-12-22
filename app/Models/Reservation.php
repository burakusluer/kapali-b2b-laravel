<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'offer_id',
        'demand_id',
        'buyer_company_id',
        'seller_company_id',
        'quantity',
        'unit_price',
        'reserved_at',
        'expires_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reserved_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class);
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

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
