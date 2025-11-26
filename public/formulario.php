<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="css/style4.css">
</head>
<body>

<h2>Cadastro</h2>

    <div class="cadastro">
<form action="cadastrar.php" method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Número:</label><br>
    <input type="text" name="numero" required><br><br>

    <label>Senha:</label><br>
    <input type="password" name="senha" required><br><br>

    <button type="submit">Cadastrar</button>

    </div>
</form>

</body>
</html>
