<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImcModel extends Model
{
    protected $table = 'imc';
    public $timestamps = false;
    

    public function faixas()
    {
        return $this->belongsTo(FaixasModel::class, 'idFaixa');
    }
}
