<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Transaction;

class Supplier extends Model
{
  use SoftDeletes;

  protected $fillable = [
    'name',
    'code',
    'phone',
    'email',
    'address',
    'note',
    'file_photo',
    'status'
  ];

  public function getPhotoUrlAttribute(): ?string
  {
    return $this->file_photo ? Storage::url($this->file_photo) : null;
  }


}
