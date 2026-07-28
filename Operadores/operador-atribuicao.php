<?php

$total = 200.00;

$valorA = $total;

$desconto = 10;

$formula = $desconto / 100;

$valorA *= $formula;


$total -= $valorA;

echo $total;

