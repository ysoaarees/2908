<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Pessoa</title>
</head>
<body>
    <h1>Cadastro de Pessoa</h1>

    <form method="POST" action="index.php">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="cpf">CPF:</label>
        <input type="text" id="cpf" name="cpf" required><br><br>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>

    <h2>Pessoas Cadastradas</h2>
    <ul>
        <?php foreach ($pessoas as $pessoa): ?>
            <li><?= $pessoa['nome'] ?> - <?= $pessoa['cpf'] ?> - <?= $pessoa['telefone'] ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
