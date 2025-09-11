<!-- resources/views/contato-dados.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dados Recebidos</title>
</head>
<body>
    <h1>Dados Recebidos</h1>

    <p><strong>Nome:</strong> {{ $nome }}</p>
    <p><strong>E-mail:</strong> {{ $email }}</p>
    <p><strong>Telefone:</strong> {{ $telefone }}</p>

    <br>
    <a href="{{ route('contato.dados') }}">Voltar ao Formulário</a>
    
</body>
</html>

