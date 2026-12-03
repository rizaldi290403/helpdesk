<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMaintenance extends Model
{
    protected $fillable = [
        'asset_id',
        'reported_at',
        'completed_at',
        'title',
        'problem_description',
        'action_taken',
        'handled_by',
        'cost',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'reported_at' => 'date',
            'completed_at' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
