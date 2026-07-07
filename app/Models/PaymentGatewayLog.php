<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGatewayLog extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'gateway',
        'payload',
        'response',
    ];
}
