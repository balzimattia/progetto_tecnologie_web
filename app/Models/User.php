<?php

namespace app\Models;

//use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['nome_cognome', 'data_di_nascita', 'ruolo', 'username', 'password',
        'centro_assistenza_id', 'specializzazione', 'tipo_prodotto'
    ];

    public function centro(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CentroAssistenza::class, 'centro_assistenza_id');
    }

    public function hasRuolo($ruolo): bool
    {return $this->ruolo == $ruolo;}
}

