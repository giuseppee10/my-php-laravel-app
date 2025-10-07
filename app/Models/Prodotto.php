<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodotto extends Model
{
    protected $table = 'Prodotti';
    protected $primaryKey = 'ProdottoID';
    public $timestamps = false;

    protected $fillable = ['NomeProdotto','Prezzo','QuantitaDisponibile'];

    public function ordini()
    {
        return $this->hasMany(Ordine::class, 'ProdottoID', 'ProdottoID');
    }
}