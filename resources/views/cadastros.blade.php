<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-gear-fill"></i> Gerenciamento Geral</h2>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">Voltar ao Início</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white">
            <ul class="nav nav-pills card-header-pills" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="pills-produtos-tab" data-bs-toggle="tab" data-bs-target="#pills-produtos" type="button">Produtos</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="pills-fornecedores-tab" data-bs-toggle="tab" data-bs-target="#pills-fornecedores" type="button">Fornecedores</button>
                </li>
            </ul>
        </div>
        
        <div class="card-body">
            <div class="tab-content" id="pills-tabContent">
                
                <div class="tab-pane fade show active" id="pills-produtos" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4 border-end">
                            <h5 class="mb-3">Novo Produto</h5>
                            <form action="{{ route('produtos.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="small fw-bold">Nome</label>
                                    <input type="text" name="nome" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label class="small fw-bold">Preço</label>
                                    <input type="number" name="preco" step="0.01" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold">Fornecedor Único</label>
                                    <select name="fornecedor_id" class="form-select" required>
                                        <option value="">Selecione...</option>
                                        @foreach($fornecedores as $f)
                                            <option value="{{ $f->id }}">{{ $f->nome }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Salvar Produto</button>
                            </form>
                        </div>
                        <div class="col-md-8 px-4">
                            <h5 class="mb-3">Produtos Cadastrados</h5>
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nome</th>
                                        <th>Preço</th>
                                        <th>Fornecedor</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($produtos as $p)
                                    <tr>
                                        <td>{{ $p->nome }}</td>
                                        <td>R$ {{ number_format($p->preco, 2, ',', '.') }}</td>
                                        <td><span class="badge bg-secondary">{{ $p->fornecedor->nome ?? 'N/A' }}</span></td>
                                        <td>
                                            <div class="d-flex">
                                                <button class="btn btn-sm text-primary border-0" data-bs-toggle="modal" data-bs-target="#editProd{{ $p->id }}">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>

                                                <form action="{{ route('produtos.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Excluir este produto?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm text-danger border-0"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>

                                            <div class="modal fade" id="editProd{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content text-start">
                                                        <form action="{{ route('produtos.update', $p->id) }}" method="POST">
                                                            @csrf @method('PUT')
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Editar Produto</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Nome</label>
                                                                    <input type="text" name="nome" class="form-control" value="{{ $p->nome }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Preço</label>
                                                                    <input type="number" name="preco" step="0.01" class="form-control" value="{{ $p->preco }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Fornecedor</label>
                                                                    <select name="fornecedor_id" class="form-select" required>
                                                                        @foreach($fornecedores as $f_list)
                                                                            <option value="{{ $f_list->id }}" {{ $f_list->id == $p->fornecedor_id ? 'selected' : '' }}>
                                                                                {{ $f_list->nome }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary">Atualizar</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-fornecedores" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4 border-end">
                            <h5 class="mb-3">Novo Fornecedor</h5>
                            <form action="{{ route('fornecedores.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nome do Fornecedor</label>
                                    <input type="text" name="nome" class="form-control" placeholder="Ex: Distribuidora X" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">CNPJ</label>
                                    <input type="text" name="cnpj" class="form-control" placeholder="00.000.000/0000-00" required>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-lg"></i> Cadastrar Fornecedor
                                </button>
                            </form>
                        </div>
                        <div class="col-md-8 px-4">
                            <h5 class="mb-3">Lista de Fornecedores</h5>
                            <table class="table table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nome</th>
                                        <th>CNPJ</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($fornecedores as $f)
                                    <tr>
                                        <td>{{ $f->nome }}</td>
                                        <td>{{ $f->cnpj }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <button class="btn btn-sm text-primary border-0" data-bs-toggle="modal" data-bs-target="#editForn{{ $f->id }}">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>

                                                <form action="{{ route('fornecedores.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Excluir fornecedor e seus produtos?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm text-danger border-0"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>

                                            <div class="modal fade" id="editForn{{ $f->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content text-start">
                                                        <form action="{{ route('fornecedores.update', $f->id) }}" method="POST">
                                                            @csrf @method('PUT')
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Editar Fornecedor</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Nome</label>
                                                                    <input type="text" name="nome" class="form-control" value="{{ $f->nome }}" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">CNPJ</label>
                                                                    <input type="text" name="cnpj" class="form-control" value="{{ $f->cnpj }}" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-success">Salvar Alterações</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var hash = window.location.hash;
        if (hash) {
            var triggerEl = document.querySelector('button[data-bs-target="' + hash + '"]');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }
        }
    });
</script>
</body>
</html>