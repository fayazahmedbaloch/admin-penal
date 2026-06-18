<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'customer_name',
        'phone_number',
        'price',
        'currency',
        'product_type',
        'product_size',
        'design_id',
        'color_1',
        'color_2',
        'name_on_product',
        'special_instructions',
        'status',
        'created_by',
        'started_at',
        'completed_at',
        'picked_up_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'picked_up_at' => 'datetime',
    ];

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at', 'desc');
    }

    public function smsLogs(): HasMany
    {
        return $this->hasMany(SmsLog::class);
    }

    // Scopes for status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProduction($query)
    {
        return $query->where('status', 'in_production');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePickedUp($query)
    {
        return $query->where('status', 'picked_up');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Helper method to generate order number
    public static function generateOrderNumber(): string
    {
        $lastOrder = self::orderBy('id', 'desc')->first();
        $nextNumber = ($lastOrder?->id ?? 0) + 1001;
        return 'AB' . $nextNumber;
    }

    // Check if order can be marked as completed
    public function canMarkAsCompleted(): bool
    {
        return $this->status === 'in_production';
    }

    // Check if order can be picked up
    public function canMarkAsPickedUp(): bool
    {
        return $this->status === 'completed';
    }

    // Check if production can be started
    public function canStartProduction(): bool
    {
        return $this->status === 'pending';
    }
}
