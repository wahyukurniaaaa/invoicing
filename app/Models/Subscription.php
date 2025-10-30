<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable; // <-- MAGIC
use Illuminate\Database\Eloquent\SoftDeletes; // <-- MAGIC


class Subscription extends Model
{
    use HasFactory,Auditable,SoftDeletes;

    protected $fillable = [
        'team_id',
        'plan_id',
        'status',
        'ends_at',
    ];

    protected $casts = [
        'ends_at' => 'datetime',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
