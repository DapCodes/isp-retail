<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternetPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'package_name',
        'download_speed',
        'upload_speed',
        'price',
        'radius_profile',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function services(): HasMany
    {
        return $this->hasMany(CustomerService::class, 'package_id');
    }
}
