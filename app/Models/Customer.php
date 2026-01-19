<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
  use SoftDeletes;

  protected $fillable = [
    'code',
    'name',
    'company',
    'phone',
    'email',
    'address',
    'note',
    'photo',
    'status',
  ];

  protected $appends = ['photo_url'];

  public function getPhotoUrlAttribute(): ?string
  {
    if (!$this->photo) return null;
    return asset('storage/' . $this->photo);
  }
}
