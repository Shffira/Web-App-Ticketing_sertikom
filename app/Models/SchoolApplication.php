<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SchoolApplication extends Model
{
    protected $fillable = [
        'user_id',
        'school_package_id',
        'school_name',
        'pic_name',
        'phone',
        'visit_date',
        'participant_count',
        'notes',
        'status',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'reviewed_at' => 'datetime',
            'participant_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolPackage(): BelongsTo
    {
        return $this->belongsTo(SchoolPackage::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
