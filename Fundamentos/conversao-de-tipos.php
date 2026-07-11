<?php

$valor = "1";

$valor *= 2;
$valor *= 2.5;
$novoValor = (string) $valor;

var_dump(get_debug_type($novoValor));