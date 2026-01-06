<?php

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: /');
    exit();
}

$usuario_id = auth()->id;
$livro_id = $_POST['livro_id'];
$avaliacao = $_POST['avaliacao'];
$nota = $_POST['nota'];



$validacoes = Validacao::validar([
    'avaliacao' => ['required'],
    'nota' => ['required']
], $_POST);

if ($validacoes->naoPassou()) {
    header('Location: /livro?id=' . $livro_id);
    exit();
}


$database->query(
    query: "insert into avaliacoes (usuario_id, livro_id, avaliacao, nota)
    values ( :usuario_id, :livro_id, :avaliacao, :nota );",
    params: [
        "usuario_id" => $usuario_id,
        "livro_id" => $livro_id,
        "avaliacao" => $avaliacao,
        "nota" => $nota
    ]

);

flash()->push("mensagem", "Avaliacao criada com sucesso!");
header("Location: /livro?id=" . $livro_id);
exit();
