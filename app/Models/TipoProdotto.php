<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoProdotto extends Model
{
    use HasFactory;

    protected $table = 'tipo_prodotto';
    protected $fillable = ['tipo'];
    public $timestamps = false;



    public function tecnici()
    {
        return $this->hasMany(User::class, 'tipo_prodotto');
    }

    public function prodotti()
    {
        return $this->hasMany(Prodotto::class, 'tipo_prodotto');
    }

    public static function exist($tipo)
    {
        return self::where('tipo', $tipo)->exists();
    }
}
