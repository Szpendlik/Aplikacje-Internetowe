<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calculation extends Model
{
    /**
     * Pola możliwe do masowego przypisania.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'input_value',
        'unit_from',
        'unit_to',
        'result_value',
        'formatted_result',
    ];

    /**
     * Rzutowanie typów kolumn.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'input_value'  => 'float',
            'result_value' => 'float',
        ];
    }

    /**
     * Relacja: obliczenie należy do konkretnego użytkownika (osoby).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
