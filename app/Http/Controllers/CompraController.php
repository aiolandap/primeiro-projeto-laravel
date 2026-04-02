<?php

namespace App\Http\Controllers; // Verifique se esta linha está correta

use Illuminate\Http\Request;
use App\Models\Produto; // Se for usar produtos aqui

class CompraController extends Controller
{
    public function finalizar(Request $request)
    {
        // Sua lógica de finalizar aqui
        session()->forget('carrinho');
        return redirect('/')->with('success', 'Compra finalizada!');
    }
}