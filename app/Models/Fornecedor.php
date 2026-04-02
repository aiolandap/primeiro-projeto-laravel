<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    // Força o nome da tabela caso o banco não esteja no padrão inglês
    protected $table = 'fornecedores';

    // Desativa a proteção de campos (Resolve o erro do CNPJ sumir)
    protected $guarded = [];

    // Relacionamento
    public function produtos()
    {
        return $this->hasMany(Produto::class, 'fornecedor_id');
    }
}