<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallLog extends Model
{
    protected $fillable = [
        'queue_id',
        'counter_id',
        'called_at',
        'repeated',
        'sound_played',
    ];

    protected $casts = [
        'called_at' => 'datetime',
        'sound_played' => 'boolean',
    ];

    public function queue(): BelongsTo
    {
        return $this->belongsTo(Queue::class);
    }

    public function counter(): BelongsTo
    {
        return $this->belongsTo(Counter::class);
    }
}

