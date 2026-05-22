<?php
// app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'address',
        'payment_method',
        'delivery_time',
        'status',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    const STATUSES = [
        'draft', 'submitted', 'approved',
        'processing', 'ready', 'completed', 'cancelled'
    ];

    const STOCK_DEDUCTED_STATUSES = [
        'approved', 'processing', 'ready', 'completed'
    ];

    public function user()    { return $this->belongsTo(User::class); }
    public function items()   { return $this->hasMany(OrderItem::class); }

    public function recalculateTotal()
    {
        $this->update(['total_amount' => $this->items()->sum('subtotal')]);
    }

    public function isDraft(): bool       { return $this->status === 'draft'; }
    public function isSubmitted(): bool   { return $this->status === 'submitted'; }
    public function isEditable(): bool    { return $this->status === 'draft'; }
    public function isCancellable(): bool { return in_array($this->status, ['draft', 'submitted']); }

    public function stockAlreadyDeducted(): bool
    {
       return in_array($this->status, ['submitted', 'processing']);
    }
}