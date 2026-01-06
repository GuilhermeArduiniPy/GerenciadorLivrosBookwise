<?php

class Validacao
{

    public $validacoes = [];

    public function __construct() {}

    public static function Validar($regras, $dados)
    {

        $validacao = new self;
        //nome do campo e regras[]
        foreach ($regras as $campo => $regrasDoCampo) {

            foreach ($regrasDoCampo as $regra) {

                $valorDoCampo = $dados[$campo];

                if ($regra == 'confirmed') {

                    $validacao->$regra($campo, $valorDoCampo, $dados["{$campo}_confirmacao"]);
                } elseif (str_contains($regra, ':')) {
                    $temp = explode(':', $regra);
                    $regra = $temp[0];
                    $regraArg = $temp[1];
                    $validacao->$regra($regraArg, $campo, $valorDoCampo);
                } else {

                    $validacao->$regra($campo, $valorDoCampo);
                }
            }
        }

        return $validacao;
    }

    private function required($campo, $valor)
    {
        $valor = trim($valor);
        if (strlen($valor) == 0) {
            $this->validacoes[] = "O $campo e obrigatorio!";
        }
    }

    private function email($campo, $valor)
    {
        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            $this->validacoes[] = " O $campo e invalido!";
        }
    }

    private function confirmed($campo, $valor, $valorDeConfirmacao)
    {
        if ($valor != $valorDeConfirmacao) {

            $this->validacoes[] = "O $campo de confirmacao esta diferente!";
        }
    }

    private function min($min, $campo, $valor)
    {
        if (strlen($valor) < $min) {
            $this->validacoes[] = "O $campo precisa ter o minimo de $min caracteres. ";
        }
    }

    private function max($max, $campo, $valor)
    {
        if (strlen($valor) > $max) {
            $this->validacoes[] = "O $campo precisa ter o maximo de $max caracteres. ";
        }
    }

    private function strong($campo, $valor)
    {
        if (!strpbrk($valor, '!@#$%^&*()_-+=/?|')) {
            $this->validacoes[] = "A $campo precisa ter no minimo um caracter especial";
        }
    }

    private function unique($tabela, $campo, $valor)
    {
        if (strlen($valor) == 0) {
            return;
        }

        $db = new Database(config('dbsql'));

        $resultado = $db->query(
            query: "select * from $tabela where $campo = :valor
        ",
            params: [
                "valor" => $valor
            ]
        )
            ->fetch();

        if ($resultado) {
            $this->validacoes[] = " Esse $campo ja foi cadastrado! ";
        }
    }

    public function naoPassou($nomeCustomizado = null)
    {

        $chave = 'validacoes';
        if ($nomeCustomizado) {
            $chave .= '_' . $nomeCustomizado;
        }
        flash()->push($chave, $this->validacoes);

        return sizeof($this->validacoes) > 0;
    }
}
