<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camera extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'type',
        'price_per_day',
        'status',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
