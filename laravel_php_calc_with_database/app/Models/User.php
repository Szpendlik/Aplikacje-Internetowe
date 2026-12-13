<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Pola możliwe do masowego przypisania.
     *
     * @var list<string>
     */
    protected $fillable = [
        'login',
        'name',
        'role',
        'password',
    ];

    /**
     * Pola ukrywane przy serializacji.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Rzutowanie typów atrybutów.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relacja: użytkownik ma wiele wykonanych obliczeń (działań).
     */
    public function calculations(): HasMany
    {
        return $this->hasMany(Calculation::class);
    }

    /**
     * Sprawdza, czy użytkownik ma rolę administratora.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
