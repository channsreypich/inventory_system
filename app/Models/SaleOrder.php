<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaleOrder extends Model
{
    protected $fillable = [
        'so_no','customer_id','status',
        'currency','discount_type','discount_value','discount_amount',
        'vat_percent','vat_amount','subtotal','grand_total',
        'note','ordered_at','invoiced_at','created_by',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'invoiced_at' => 'datetime',
    ];

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function lines(): HasMany { return $this->hasMany(SaleOrderLine::class); }
}
