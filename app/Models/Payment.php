<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- MAGIC

class Payment extends Model
{
    use HasFactory, SoftDeletes, Auditable; // <-- PAKAI TRAIT-NYA

    protected $fillable = [
        'invoice_id',
        'amount_paid',
        'payment_method',
        'reference_code',
        'paid_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
