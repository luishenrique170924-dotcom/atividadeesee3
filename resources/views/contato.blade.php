<!-- resources/views/contato.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contato</title>
</head>
<body>
    <h1>Formulário de Contato</h1>

    @if(isset($nome) && isset($email) && isset($telefone))
        <h2>Dados Recebidos:</h2>
        <ul>
            <li><strong>Nome:</strong> {{ $nome }}</li>
            <li><strong>E-mail:</strong> {{ $email }}</li>
            <li><strong>Telefone:</strong> {{ $telefone }}</li>
        </ul>
    @endif

    <!-- Formulário para coletar dados -->
    <form action="{{ route('contato.dados') }}" method="POST">
        @csrf
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" required><br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>

