<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'ticket_id', 'school_package_id', 'quantity', 'unit_price', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    /** Nama item. Muat relasi ticket dan schoolPackage dulu (eager loading). */
    public function itemName(): string
    {
        return $this->ticket?->name ?? $this->schoolPackage?->name ?? 'Item';
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function schoolPackage(): BelongsTo
    {
        return $this->belongsTo(SchoolPackage::class);
    }
}
