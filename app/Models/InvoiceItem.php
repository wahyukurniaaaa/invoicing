<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- MAGIC

class InvoiceItem extends Model
{
    use HasFactory, Auditable,SoftDeletes;


    protected $fillable = [
        'invoice_id',
        'description',
        'qty',
        'unit',
        'price',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
