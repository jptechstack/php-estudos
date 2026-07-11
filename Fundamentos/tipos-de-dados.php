<?php

$nome = 'João';
$sobrenome = 'Silva';
$idade = 30;
$altura = 1.75;
$ativo = true;

$nome = 'João $sobrenome';
$nome = "João $sobrenome";


$aeras = ['Gol', 'Latam', 'Azul', 'Passaredo'];

class Pessoa {
    public $nome;
    public $sobrenome;
    public $idade;
    public $altura;
    public $ativo;

    public function __construct($nome, $sobrenome, $idade, $altura, $ativo) {
        $this->nome = $nome;
        $this->sobrenome = $sobrenome;
        $this->idade = $idade;
        $this->altura = $altura;
        $this->ativo = $ativo;
    }
}

$pessoa = new Pessoa($nome, $sobrenome, $idade, $altura, $ativo);

$linhasAereas = function(): iterable {
    return ["Gol", "Latam", "Azul", "Passaredo"];
};

function executar(mixed $param): void {
    echo "Executando a função com o parâmetro: " . $param;
}

$nulo = null;

$arquivo = fopen('Fundamentos/variaveis.php', 'a+');


echo "<br/>";
echo gettype($nulo); //exibe o tipo da variável $nome
echo "<br/>";
echo get_debug_type($nulo); //exibe o tipo da variável $nome de forma mais detalhada
echo "<br/>";
// var_dump(is_iterable($linhasAereas));
// var_dump(is_callable($linhasAereas));