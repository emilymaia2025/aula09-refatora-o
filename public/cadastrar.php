<?php

if (isset($_POST['nome']) && isset($_POST['numero']) && isset($_POST['senha'])) {

    $nome = $_POST['nome'];
    $numero = $_POST['numero'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); 

    $novoUsuario = [
        "nome" => $nome,
        "numero" => $numero,
        "senha" => $senha
    ];

    $arquivo = 'users.json';

    if (!file_exists($arquivo)) {
        file_put_contents($arquivo, json_encode([]));
    }

    $usuarios = json_decode(file_get_contents($arquivo), true);

    $usuarios[] = $novoUsuario;

    file_put_contents($arquivo, json_encode($usuarios, JSON_PRETTY_PRINT));

    echo "Usuário cadastrado com sucesso!";
} else {
    echo "Erro: dados incompletos.";
}
?>
