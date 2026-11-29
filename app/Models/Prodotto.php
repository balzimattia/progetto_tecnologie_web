<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Expr\BinaryOp\Mod;
use App\Models\Malfunzionamento;

class Prodotto extends Model
{
    use HasFactory;

    protected $table = 'prodotto';
    protected $fillable = ['nome', 'descrizione', 'foto', 'note_tecniche', 'modalita_installazione', 'tipo_prodotto'];
    public $timestamps = false;


    public function malfunzionamenti()
    {
        return $this->hasMany(Malfunzionamento::class);
    }

    public static function search($search){
        //il primo cerca la prima parola, l'altro l'inizio delle altre grazie allo spazio
        $user = Auth::user();
        if ($user?->hasRuolo(3))
            return Prodotto::where('descrizione', 'like', "{$search}%")->where('tipo_prodotto', $user->tipo_prodotto)->
            orWhere('descrizione', 'like', "% {$search}%")->where('tipo_prodotto', $user->tipo_prodotto);
        else return Prodotto::where('descrizione', 'like', "{$search}%")->orWhere('descrizione', 'like', "% {$search}%");
    }

    public static function filtra($filtro)
    {
     return Prodotto::where('tipo_prodotto', 'like', "{$filtro}");
    }
}

