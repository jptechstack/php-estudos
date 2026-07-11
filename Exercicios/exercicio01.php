<?php

/**
 * TODO: 1. Crie três variáves para armazenar o seu nome, idade e esporte predileto.
 * 
 * TODO: 2. Crie um array com três tecnologias que você pretende aprender.
 * 
 * TODO: 3. Converta a variável com a idade para string e mostre com var_dump o valor dela antes e depois da conversão.
 * 
 * TODO: 4. Imprima na tela os valores de nome, idade e esporte predileto criados no escopo global po meio de uma função.
 */

// Todo 1
$nome = "João";
$idade = 25;
$esportePredileto = "Futebol";

// Todo 2
$tecnologias = ["PHP", "JavaScript", "Python"];

// Todo 3
$idadeString = (string)$idade;
var_dump($idade);
echo "<br/>";
var_dump($idadeString);
echo "<br/>";
echo "<br/>";

// Todo 4

function exibir() {
    global $nome, $idade, $esportePredileto;
    echo "Nome: $nome";
    echo "<br/>";
    var_dump(get_debug_type($nome));
    echo "<br/>";
    echo "Idade: $idade";
    echo "<br/>";
    var_dump(get_debug_type($idade));
    echo "<br/>";
    echo "Esporte Predileto: $esportePredileto";
    echo "<br/>";
    var_dump(get_debug_type($esportePredileto));
}

exibir();
