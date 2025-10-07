<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'Clienti';
    protected $primaryKey = 'ClienteID';
    public $timestamps = false;

    protected $fillable = ['Nome','Cognome','Email','DataRegistrazione'];

    public function ordini()
    {
        return $this->hasMany(Ordine::class, 'ClienteID', 'ClienteID');
    }
}