<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'file_photo',
        'qty',
        'reorder_level',
        'cost',
        'price',
        'status'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->qty <= $this->reorder_level;
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->file_photo) return null;
        return Storage::url($this->file_photo);
    }
}
