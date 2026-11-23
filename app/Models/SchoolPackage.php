<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolPackage extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price_per_person',
        'min_participants',
        'facilities',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_person' => 'decimal:2',
            'min_participants' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(SchoolApplication::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
