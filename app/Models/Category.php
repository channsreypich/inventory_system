<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'file_photo',
        'status',
    ];


    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->file_photo) return null;
        return Storage::url($this->file_photo);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }
}
