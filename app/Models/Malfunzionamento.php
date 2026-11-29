<?php

namespace app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Malfunzionamento extends Model
{
    use HasFactory;

    protected $table = 'malfunzionamento';
    protected $fillable = ['prodotto_id', 'titolo', 'descrizione', 'soluzione'];
    public $timestamps = false;



    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Prodotto::class);
    }

    public static function search($search)
    {
        return Malfunzionamento::where('descrizione', 'like', "%{$search}%");
    }
}

