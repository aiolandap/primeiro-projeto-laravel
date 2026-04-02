<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;

class CarrinhoController extends Controller
{
    public function adicionar($id)
    {
        $produto = Produto::findOrFail($id);
        $carrinho = session()->get('carrinho', []);

        if(isset($carrinho[$id])) {
            $carrinho[$id]['quantidade']++;
        } else {
            $carrinho[$id] = [
                "nome" => $produto->nome,
                "quantidade" => 1,
                "preco" => $produto->preco,
            ];
        }

        session()->put('carrinho', $carrinho);
        return redirect()->back()->with('success', 'Produto adicionado!');
    }

    public function remover($id)
{
    $carrinho = session()->get('carrinho', []);

    if(isset($carrinho[$id])) {
        // Se a quantidade for maior que 1, apenas diminui 1
        if($carrinho[$id]['quantidade'] > 1) {
            $carrinho[$id]['quantidade']--;
        } else {
            // Se só tiver 1 unidade, aí sim remove o item do array
            unset($carrinho[$id]);
        }
        
        // Salva o carrinho atualizado na sessão
        session()->put('carrinho', $carrinho);
    }

    return redirect()->back()->with('success', 'Item atualizado!');
}
} // <--- ESTA CHAVE FECHA A CLASSE. NÃO PODE TER NADA DEPOIS DELA.