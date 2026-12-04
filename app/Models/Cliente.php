<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class Cliente extends Model
{
    use Notifiable;

    protected $table = 'clientes';

    protected $fillable = [
        'nome',
        'email',
        'data_nascimento',
        'profissao',
        'genero',
        'telefone',
        'endereco',
        'last_birthday_notified_year',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function routeNotificationForMail(): ?string
    {
        return $this->email;
    }

    public function isBirthdayToday(): bool
    {
        return $this->data_nascimento
            ->copy()
            ->year(now()->year)
            ->isToday();
    }

    public function getDataNascimentoFormatadaAttribute(): string
    {
        return $this->data_nascimento->format('d/m');
    }
}
