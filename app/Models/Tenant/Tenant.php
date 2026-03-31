<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

class Tenant extends Model
{
    protected $fillable = [
        'plan_id',
        'name',
        'company',
        'cnpj',
        'email',
        'phone',
        'whatsapp',
        'zip_code',
        'state',
        'city',
        'district',
        'street',
        'complement',
        'number',
        'status',
        'subscription_status',
        'observations',
        'expires_at',
        'last_payment_id'
    ];
    
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function plans()
    {
        return $this->belongsTo(Tenant::class);
    }
}
