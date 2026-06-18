<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Design extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_type_id',
        'product_size_id',
        'product_size_ids',
        'title',
        'image',
        'price',
        'currency',
        'is_featured',
        'is_active',
        'start_date',
        'end_date',
        'sort_order',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'product_size_ids' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class, 'product_type_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function productSize(): BelongsTo
    {
        return $this->belongsTo(ProductSize::class, 'product_size_id');
    }

    // Scope for active designs
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope for featured designs
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope for designs within date range
    public function scopeInDateRange($query)
    {
        $now = now()->toDateString();
        return $query->where(function ($q) use ($now) {
            $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
        })->where(function ($q) use ($now) {
            $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
        });
    }

    // Scope for product type
    public function scopeByProductType($query, $productTypeId)
    {
        return $query->where('product_type_id', $productTypeId);
    }

    // Helper method to check if design is in date range
    public function isInDateRange(): bool
    {
        $now = now()->toDateString();
        
        if ($this->start_date && $this->start_date > $now) {
            return false;
        }
        
        if ($this->end_date && $this->end_date < $now) {
            return false;
        }
        
        return true;
    }
}
