<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    public const CATEGORIES = ['Jaringan', 'Printer', 'Software', 'Hardware', 'Akun & Email', 'Lainnya'];

    public const PRIORITIES = ['rendah', 'sedang', 'tinggi'];

    protected $fillable = [
        'ticket_number',
        'reporter_id',
        'reporter_name',
        'trouble',
        'category',
        'priority',
        'status',
        'resolution',
        'handled_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}