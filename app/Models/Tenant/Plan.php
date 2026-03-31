<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'value',
        'description'
    ];

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

}
