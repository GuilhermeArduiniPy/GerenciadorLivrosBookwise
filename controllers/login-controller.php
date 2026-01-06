<?php
$mensagem = $_REQUEST['mensagem'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = $_POST['email'];

    $senha = $_POST['senha'];

    $validacoes = Validacao::validar([
        'email' => ['required', 'email'],
        'senha' => ['required']
    ], $_POST);

    if ($validacoes->naoPassou('login')) {
        header('Location: /login');
        exit();
    }

    $usuario = $database->query(
        query: "select * from  usuarios where email = :email",
        class: Usuario::class,
        params: [
            'email' => $email
        ]
    )->fetch();



    if ($usuario) {

        if (!password_verify($_POST['senha'], $usuario->senha)) {
            flash()->push('validacoes_login', ['Usuario ou Senha nao encontrados!']);
            header('Location: /login');
            exit();
        }

        $_SESSION['auth'] = $usuario;
        flash()->push('mensagem', 'Seja bem vindo ' . $usuario->nome . ' !');
        header('Location: /');
        exit();
    }
}

view('login');
