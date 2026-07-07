<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketSupport extends Model
{
    use HasFactory;

    protected $table = 'ticket_supports';

    protected $fillable = [
        'customer_id',
        'subject',
        'description',
        'status',
        'priority',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
