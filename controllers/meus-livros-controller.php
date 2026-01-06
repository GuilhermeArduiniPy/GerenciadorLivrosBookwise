<?php

if (!auth()) {
    header('Location: /');
    exit();
}

$livros = Livro::getByUserId(auth()->id);



view('meus-livros', ['livros' => $livros]);
