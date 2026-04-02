<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fornecedor;

class FornecedorController extends Controller
{
    public function store(Request $request)
    {
        // Esta linha vai PARAR o sistema e mostrar o que o formulário enviou
        // Se o erro de "Field cnpj" persistir SEM aparecer a tela preta, 
        // o Laravel não está lendo este arquivo.

        $request->validate([
            'nome' => 'required|string|max:255',
            'cnpj' => 'required|string'
        ]);

        Fornecedor::create([
            'nome' => $request->nome,
            'cnpj' => $request->cnpj
        ]);

        return redirect()->to(route('views.cadastros') . '#pills-fornecedores')
                     ->with('success', 'Fornecedor cadastrado!');
    }

    public function destroy($id)
    {
        $fornecedor = Fornecedor::findOrFail($id);

        // 1. Apaga todos os produtos vinculados a este fornecedor primeiro
        $fornecedor->produtos()->delete();

        // 2. Agora apaga o fornecedor
        $fornecedor->delete();

        return redirect()->to(route('views.cadastros') . '#pills-fornecedores')
                        ->with('success', 'Fornecedor e seus produtos foram excluídos!');
    }
    public function update(Request $request, $id)
{
    // 1. Encontra o fornecedor no banco pelo ID
    $fornecedor = Fornecedor::findOrFail($id);

    // 2. Valida os dados que vieram do Modal de edição
    $request->validate([
        'nome' => 'required|string|max:255',
        'cnpj' => 'required|string'
    ]);

    // 3. Atualiza os dados
    $fornecedor->update([
        'nome' => $request->nome,
        'cnpj' => $request->cnpj
    ]);

    // 4. Volta para a mesma aba de fornecedores com mensagem de sucesso
    return redirect()->to(route('views.cadastros') . '#pills-fornecedores')
                     ->with('success', 'Fornecedor atualizado com sucesso!');
    }
}