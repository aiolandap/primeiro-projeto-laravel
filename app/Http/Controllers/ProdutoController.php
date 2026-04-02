<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produtos = \App\Models\Produto::all();
        $carrinho = session()->get('carrinho', []);
        return view('produtos.index', compact('produtos', 'carrinho'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Valida os dados
        $dados = $request->validate([
            'nome' => 'required',
            'preco' => 'required|numeric',
            'fornecedor_id' => 'required'
        ]);

        // 2. SALVA NO BANCO (O comando principal)
        \App\Models\Produto::create($dados);

        // 3. Volta para a tela de cadastros com mensagem de sucesso
        return redirect()->route('views.cadastros')->with('success', 'Salvo com sucesso!');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $produto = \App\Models\Produto::findOrFail($id);
        $produto->delete();

        // ESTA LINHA É A QUE TIRA A TELA BRANCA:
        return redirect()->back()->with('success', 'Produto excluído com sucesso!');
    }
    public function update(Request $request, $id)
{
    $produto = \App\Models\Produto::findOrFail($id);
    
    $request->validate([
        'nome' => 'required|string|max:255',
        'preco' => 'required|numeric',
        'fornecedor_id' => 'required|exists:fornecedores,id'
    ]);

    $produto->update($request->all());

    return redirect()->back()->with('success', 'Produto atualizado!');
}
}

