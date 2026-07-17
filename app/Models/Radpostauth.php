<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Radpostauth extends Model
{
    protected $table = 'radpostauth';

    const UPDATED_AT = null;

    const CREATED_AT = 'authdate';

    protected $fillable = [
        'username',
        'pass',
        'reply',
        'authdate',
    ];

    protected function casts(): array
    {
        return [
            'authdate' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(CustomerService::class, 'username', 'username');
    }
}
