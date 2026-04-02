<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card-menu {
            transition: transform 0.3s, shadow 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        .card-menu:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        }
    </style>
</head>
<body class="bg-light">

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="text-center w-100">
        <h1 class="mb-5 fw-bold text-dark text-uppercase">Painel de Controle</h1>
        
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 card-menu p-4">
                    <div class="card-body">
                        <div class="display-1 text-primary mb-3">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <h2 class="card-title h4 fw-bold">CADASTRO</h2>
                        <p class="text-muted">Gerencie produtos e fornecedores</p>
                        <a href="{{ route('views.cadastros') }}" class="btn btn-primary w-100 mt-2">Acessar Cadastros</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 card-menu p-4">
                    <div class="card-body">
                        <div class="display-1 text-success mb-3">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <h2 class="card-title h4 fw-bold">COMPRAS</h2>
                        <p class="text-muted">Realize vendas e adicione itens ao carrinho.</p>
                        <a href="{{ route('produtos.index') }}" class="btn btn-success w-100 mt-2">Ir para a Loja</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>