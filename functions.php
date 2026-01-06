<?php

function view($view, $data = [])
{
    foreach ($data as $key => $value) {
        $$key = $value;
    }

    require "views/template/app.php";
}

function dd(...$dump)
{
    echo '<pre>';
    var_dump($dump);
    echo '</pre>';
    die();
}

function abort($code)
{
    http_response_code($code);
    view($code);
    exit();
}


function flash()
{
    return new Flash;
}

function config($chave = null)
{
    $config = require 'config.php';

    if (isset($chave)) {
        return $config[$chave];
    }

    return $config;
}


function auth()
{
    if (! isset($_SESSION['auth'])) {
        return null;
    }

    return $_SESSION['auth'];
}
