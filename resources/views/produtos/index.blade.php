<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Estoque - Carrinho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-cart4"></i> Carrinho de Compras</h2>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Voltar ao Painel
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-box-seam"></i> Produtos Disponíveis</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produto</th>
                                <th>Preço</th>
                                <th>Fornecedor</th> 
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produtos as $produto)
                                <tr class="align-middle">
                                    <td>{{ $produto->nome }}</td>
                                    <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $produto->fornecedor->nome ?? 'Sem Fornecedor' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('carrinho.adicionar', $produto->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="bi bi-plus-lg"></i> Adicionar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4">Nenhum produto cadastrado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-cart3"></i> Meu Carrinho</h5>
                    <span class="badge bg-primary">{{ count(session('carrinho', [])) }} Itens</span>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        @php $totalGeral = 0; @endphp

                        @forelse(session('carrinho', []) as $id => $item)
                            @php $totalGeral += $item['preco'] * $item['quantidade']; @endphp
                            
                            <li class="list-group-item d-flex justify-content-between align-items-start border-0 px-0">
                                <div style="flex-grow: 1;">
                                    <div class="fw-bold">{{ $item['nome'] }}</div>
                                    <small class="text-muted">
                                        {{ $item['quantidade'] }}x R$ {{ number_format($item['preco'], 2, ',', '.') }}
                                    </small>
                                </div>
                                <div class="text-end me-2">
                                    <span class="fw-bold">R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}</span>
                                </div>
                                <form action="{{ route('carrinho.remover', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-danger p-0"><i class="bi bi-trash"></i></button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted">Carrinho vazio</li>
                        @endforelse
                    </ul>

                    @if(count(session('carrinho', [])) > 0)
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0 text-secondary">Total:</h5>
                                <h4 class="text-primary fw-bold mb-0">R$ {{ number_format($totalGeral, 2, ',', '.') }}</h4>
                            </div>
                            
                            <form action="{{ route('compras.finalizar') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm py-3" onclick="return confirm('Deseja finalizar a compra?')">
                                    <i class="bi bi-cart-check-fill"></i> Finalizar Compra
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>