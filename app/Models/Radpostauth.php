<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Radpostauth extends Model
{
    protected $table = 'radpostauth';

    const UPDATED_AT = null;
    const CREATED_AT = 'authdate';

    protected $fillable = [
        'username',
        'reply',
        'authdate',
    ];
}
