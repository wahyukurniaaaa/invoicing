<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // <-- MAGIC

class QuoteComment extends Model
{
    use HasFactory, SoftDeletes, Auditable; // <-- PAKAI TRAIT-NYA

    protected $fillable = [
        'quote_id',
        'user_id', // Nullable
        'body',
    ];

    public function quote()
    {
        return $this->belongsTo(Quote::class);
    }

    /**
     * Komentar bisa jadi milik User (tim internal)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cek apakah komentar ini dari Klien (user_id == null)
     */
    public function isFromClient(): bool
    {
        return $this->user_id === null;
    }
}
