<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const LABELS = [
        'pending'   => 'Menunggu pembayaran',
        'paid'      => 'Lunas',
        'cancelled' => 'Dibatalkan',
        'expired'   => 'Kedaluwarsa',
    ];

    public const TONES = ['pending' => 'sun', 'paid' => 'leaf', 'cancelled' => 'red', 'expired' => 'red'];

    protected $fillable = [
        'user_id', 'school_application_id', 'order_code', 'type', 'visit_date', 'total_amount', 'status',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'total_amount' => 'integer',
        ];
    }

    public function statusLabel(): string
    {
        return self::LABELS[$this->status] ?? $this->status;
    }

    public function statusTone(): string
    {
        return self::TONES[$this->status] ?? 'navy';
    }

    public function typeLabel(): string
    {
        return $this->type === 'school' ? 'Paket sekolah' : 'Tiket umum';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolApplication(): BelongsTo
    {
        return $this->belongsTo(SchoolApplication::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function eTicket(): HasOne
    {
        return $this->hasOne(ETicket::class);
    }
}
