<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordine extends Model
{
    protected $table = 'Ordini';
    protected $primaryKey = 'OrdineID';
    public $timestamps = false;

    protected $fillable = ['ClienteID','ProdottoID','Quantita','DataOrdine'];

    protected $casts = [
        'DataOrdine' => 'datetime',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'ClienteID', 'ClienteID');
    }

    public function prodotto()
    {
        return $this->belongsTo(Prodotto::class, 'ProdottoID', 'ProdottoID');
    }
}