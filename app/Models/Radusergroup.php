<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Radusergroup extends Model
{
    protected $table = 'radusergroup';

    public $timestamps = false;

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'username',
        'groupname',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(CustomerService::class, 'username', 'username');
    }
}
