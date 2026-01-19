<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'item_id','type','source','source_id','doc_no',
        'qty','unit_cost','unit_price','reason','moved_at','created_by'
    ];

    protected $casts = [
        'moved_at' => 'datetime',
    ];

    public function item(): BelongsTo { return $this->belongsTo(Item::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
