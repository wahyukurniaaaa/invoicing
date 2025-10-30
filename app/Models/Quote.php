<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quote extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'team_id',
        'client_id',
        'assigned_user_id',
        'quote_number',
        'unique_hash',
        'status',
        'issued_date',
        'subtotal',
        'discount_type',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'total',
        'terms_and_conditions',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    // Relasi
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function comments()
    {
        return $this->hasMany(QuoteComment::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
