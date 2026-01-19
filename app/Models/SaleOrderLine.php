<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleOrderLine extends Model
{
    protected $fillable = [
        'sale_order_id','item_id','qty','unit_price','line_total'
    ];

    public function order(): BelongsTo { return $this->belongsTo(SaleOrder::class, 'sale_order_id'); }
    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
}
