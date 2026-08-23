<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Cliente</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .campo {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }

        .valor {
            font-size: 1.1em;
            color: #111;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #f59e0b;
        }

        .btn-secondary {
            background: #6b7280;
        }

        .acoes {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Detalhes do Cliente</h1>

    <div class="campo">
        <span class="label">ID:</span>
        <span class="valor">#{{ $cliente->id }}</span>
    </div>

    <div class="campo">
        <span class="label">Nome:</span>
        <span class="valor">{{ $cliente->nome }}</span>
    </div>

    <div class="campo">
        <span class="label">CPF:</span>
        <span class="valor">{{ $cliente->cpf }}</span>
    </div>

    <div class="campo">
        <span class="label">E-mail:</span>
        <span class="valor">{{ $cliente->email }}</span>
    </div>

    <div class="campo">
        <span class="label">Telefone:</span>
        <span class="valor">{{ $cliente->telefone }}</span>
    </div>

    <div class="campo">
        <span class="label">Endereço:</span>
        <span class="valor">{{ $cliente->endereco ?? 'Não informado' }}</span>
    </div>

    <div class="campo">
        <span class="label">Cadastrado em:</span>
        <span class="valor">{{ $cliente->created_at->format('d/m/Y H:i') }}</span>
    </div>

    <div class="acoes">
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-edit">Editar</a>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Voltar</a>
    </div>
</div>

</body>
</html>