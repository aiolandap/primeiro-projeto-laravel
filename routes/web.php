<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\CarrinhoController;
use App\Models\Fornecedor;
use App\Models\Produto;
use App\Http\Controllers\CompraController;

Route::resource('fornecedores', FornecedorController::class);
Route::resource('produtos', ProdutoController::class);
Route::post('/produtos/salvar', [App\Http\Controllers\ProdutoController::class, 'store'])->name('produtos.store');
Route::post('/fornecedores/salvar', [App\Http\Controllers\FornecedorController::class, 'store'])->name('fornecedores.store');
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/', function () {
    return view('welcome');
});

// Rota para adicionar ao carrinho (POST por segurança)
Route::post('/carrinho/adicionar/{id}', [CarrinhoController::class, 'adicionar'])->name('carrinho.adicionar');

// Rota para remover um item específico
Route::delete('/carrinho/remover/{id}', [CarrinhoController::class, 'remover'])->name('carrinho.remover');

// Rota para atualizar a quantidade
Route::patch('/carrinho/atualizar/{id}', [CarrinhoController::class, 'atualizar'])->name('carrinho.atualizar');

Route::delete('/carrinho/remover/{id}', [CarrinhoController::class, 'remover'])->name('carrinho.remover');

Route::get('/', function () {
    return view('home');
});


/*Route::get('/cadastros', function () {
    $fornecedores = Fornecedor::all(); // Pegamos os fornecedores para o Select do produto
    return view('cadastros', compact('fornecedores'));
})->name('views.cadastros');*/


Route::get('/cadastros', function () {
    $produtos = Produto::with('fornecedor')->get(); // Carrega produtos com o fornecedor
    $fornecedores = Fornecedor::all();
    return view('cadastros', compact('produtos', 'fornecedores'));
})->name('views.cadastros');

Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy'])->name('produtos.destroy');
Route::delete('/fornecedores/{id}', [FornecedorController::class, 'destroy'])->name('fornecedores.destroy');
Route::post('/fornecedores/salvar', [FornecedorController::class, 'store'])->name('fornecedores.store');

// Rotas para Produtos
Route::put('/produtos/{id}', [App\Http\Controllers\ProdutoController::class, 'update'])->name('produtos.update');

// Rotas para Fornecedores
Route::put('/fornecedores/{id}', [App\Http\Controllers\FornecedorController::class, 'update'])->name('fornecedores.update');

Route::post('/compras/finalizar', [App\Http\Controllers\CompraController::class, 'finalizar'])->name('compras.finalizar');