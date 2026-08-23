<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Clientes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .btn-primary { background: #2563eb; }
        .btn-secondary { background: #4b5563; }
    </style>
</head>
<body>

<div class="card">
    <h1>Bem-vindo ao Sistema</h1>
    <p>Faça login gerenciar seus clientes.</p>

    @if (Route::has('login'))
        <div>
            @auth
                <a href="{{ route('clientes.index') }}" class="btn btn-primary">Acessar Clientes</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Entrar</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-secondary">Cadastrar-se</a>
                @endif
            @endauth
        </div>
    @endif
</div>

</body>
</html>