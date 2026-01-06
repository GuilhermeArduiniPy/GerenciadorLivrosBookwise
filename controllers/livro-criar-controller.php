<?php

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: /meus-livros');
    exit();
}

if (!auth()) {
    abort(403);
}

$usuario_id = auth()->id;

$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$descricao = $_POST['descricao'];
$ano_lancamento = $_POST['ano_lancamento'];


$validacoes = Validacao::validar([
    'titulo' => ['required', 'min:5'],
    'autor' => ['required'],
    'descricao' => ['required'],
    'ano_lancamento' => ['required']
], $_POST);

if ($validacoes->naoPassou()) {
    header('Location: /meus-livros');
    exit();
}


$novoNome = md5(rand());
$extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
$nomeArquivoNovo = "../images/$novoNome.$extensao";

move_uploaded_file($_FILES['imagem']['tmp_name'], 'public/' . $nomeArquivoNovo);



$database->query(
    query: "insert into livros (titulo, autor, descricao, ano_lancamento, usuario_id, imagem)
    values (:titulo, :autor, :descricao, :ano_lancamento, :usuario_id, :imagem);",
    class: Livro::class,
    params: [
        'titulo' => $_POST['titulo'],
        'autor' => $_POST['autor'],
        'descricao' => $_POST['descricao'],
        'ano_lancamento' => $_POST['ano_lancamento'],
        'usuario_id' => $usuario_id,
        'imagem' => $nomeArquivoNovo
    ]
);

flash()->push('mensagem', 'Livro cadastrado com sucesso!');
header("Location: /meus-livros");
