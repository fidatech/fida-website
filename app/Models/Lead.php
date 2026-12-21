<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'project_type',
        'budget',
        'message',
        'locale',
        'source_url',
        'interest_slug',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'status',
        'ip_address',
        'user_agent',
        'spam_score',
        'spam_reasons',
        'assigned_to',
        'contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'contacted_at' => 'datetime',
            'spam_reasons' => 'array',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
