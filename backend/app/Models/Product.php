<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
  protected $fillable = [
    'merchant_id',
    'name',
    'category',
    'description',
    'price',
    'image',
    'is_available',
  ];

  protected function casts(): array
  {
    return [
      'price' => 'decimal:2',
      'is_available' => 'boolean',
    ];
  }

  public function merchant(): BelongsTo
  {
    return $this->belongsTo(Merchant::class, 'merchant_id', 'user_id');
  }
}
