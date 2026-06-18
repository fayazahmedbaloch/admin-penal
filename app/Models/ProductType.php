<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductType extends Model
{
    protected $fillable = [
        'name',
        'type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function designs(): HasMany
    {
        return $this->hasMany(Design::class);
    }
    public function sizes()
{
    return $this->hasMany(ProductSize::class);
}
}
