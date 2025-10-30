<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable; // <-- MAGIC
use Illuminate\Database\Eloquent\SoftDeletes; // <-- MAGIC


class Plan extends Model
{
    use HasFactory, SoftDeletes, Auditable; // <-- PAKAI TRAIT-NYA

    protected $fillable = [
        'name',
        'price',
        'max_clients',
        'allow_teams',
        'allow_recurring',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'allow_teams' => 'boolean',
        'allow_recurring' => 'boolean',
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
