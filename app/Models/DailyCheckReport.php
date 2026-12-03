<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyCheckReport extends Model
{
    protected $fillable = [
        'check_date',
        'explanation',
        'submitted_by',
    ];

    protected function casts(): array
    {
        return [
            'check_date' => 'date',
        ];
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
