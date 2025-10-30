<?php

namespace App\Models;

use App\Traits\Auditable; // <-- MAGIC
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- MAGIC

class Client extends Model
{
    use HasFactory, SoftDeletes, Auditable; // <-- PAKAI TRAIT-NYA

    protected $fillable = [
        'team_id',
        'name',
        'email',
        'phone',
        'company_name',
        'address',
        'tax_id',
    ];

    // Relasi
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
