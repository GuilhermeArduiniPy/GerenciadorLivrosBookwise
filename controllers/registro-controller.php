<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $validacoes = Validacao::validar([
        'nome' => ['required'],
        'email' => ['required', 'email', 'confirmed', 'unique:usuarios'],
        'senha' => ['required', 'min:8', 'max:15', 'strong']
    ], $_POST);


    if ($validacoes->naoPassou('registro')) {
        header('Location: /login');
        exit();
    }

    $database->query(
        query: "insert into usuarios (nome, email, senha) 
        values (:nome, :email, :senha)
        ",
        params: [
            'nome' => $_POST['nome'],
            'email' => $_POST['email'],
            'senha' => password_hash($_POST['senha'], PASSWORD_BCRYPT)
        ]
    );

    flash()->push('mensagem', 'Registrado com Sucesso');
    header('location: /login');
    exit();
}

header('Location: /login');
exit();
