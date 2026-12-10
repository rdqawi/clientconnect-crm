<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Interaction extends Model
{
    public const TYPES = [
        'email' => 'Email',
        'call' => 'Phone call',
        'meeting' => 'Meeting',
    ];

    protected $fillable = [
        'customer_id',
        'user_id',
        'type',
        'interacted_at',
        'notes',
        'follow_up_date',
        'follow_up_done',
    ];

    protected function casts(): array
    {
        return [
            'interacted_at' => 'datetime',
            'follow_up_date' => 'date',
            'follow_up_done' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}