<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerService extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'package_id',
        'username',
        'password',
        'service_status',
        'start_date',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(InternetPackage::class, 'package_id');
    }

    public function radchecks(): HasMany
    {
        return $this->hasMany(Radcheck::class, 'username', 'username');
    }

    public function radreplies(): HasMany
    {
        return $this->hasMany(Radreply::class, 'username', 'username');
    }

    public function radusergroups(): HasMany
    {
        return $this->hasMany(Radusergroup::class, 'username', 'username');
    }
}
