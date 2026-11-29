<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CentroAssistenza extends Model
{
    use HasFactory;

    protected $table = 'centro_assistenza';
    protected $fillable = ['nome', 'indirizzo', 'telefono', 'email'];
    public $timestamps = false;


    public function tecnici()
    {
        return $this->hasMany(User::class);
    }
}

