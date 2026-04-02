<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = ['nome', 'preco', 'fornecedor_id'];
    protected $table = 'produtos';
    // Relacionamento: Um produto pertence a um fornecedor
    public function fornecedor() {
        return $this->belongsTo(Fornecedor::class, 'fornecedor_id');
    }
}
