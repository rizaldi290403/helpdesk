<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyCheck extends Model
{
    protected $fillable = [
        'agent_id',
        'check_date',
        'status',
        'damage_note',
        'checked_by',
        'ticket_id',
    ];

    protected function casts(): array
    {
        return [
            'check_date' => 'date',
        ];
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function examiner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function checks(): HasMany
    {
        return $this->hasMany(
            DailyCheck::class,
            'check_date',
            'check_date'
        );
    }
}