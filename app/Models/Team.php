<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Jetstream\Events\TeamCreated;
use Laravel\Jetstream\Events\TeamDeleted;
use Laravel\Jetstream\Events\TeamUpdated;
use Laravel\Jetstream\Team as JetstreamTeam;

class Team extends JetstreamTeam
{
    /** @use HasFactory<\Database\Factories\TeamFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'personal_team',
    ];

    /**
     * The event map for the model.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => TeamCreated::class,
        'updated' => TeamUpdated::class,
        'deleted' => TeamDeleted::class,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'personal_team' => 'boolean',
        ];
    }

    /**
     * Sebuah Tim memiliki satu langganan.
     */
    public function subscription()
    {
        return $this->hasOne(Subscription::class);
    }

    /**
     * Sebuah Tim memiliki banyak Klien.
     */
    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    /**
     * Sebuah Tim memiliki banyak Quotes.
     */
    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    /**
     * Sebuah Tim memiliki banyak Invoices.
     */
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
