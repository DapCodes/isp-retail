<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Radcheck extends Model
{
    protected $table = 'radcheck';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'attribute',
        'op',
        'value',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(CustomerService::class, 'username', 'username');
    }
}
