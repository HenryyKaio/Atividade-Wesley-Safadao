<?php

$dia = $_REQUEST['campo_dia'];
$mes = $_REQUEST['campo_mes'];
$ano = $_REQUEST['campo_ano'];


function Somatorio($n){
$somatorio = 0;

    for ($i=1; $i <= $n; $i++) { 
        $somatorio += $i;
    }

    return $somatorio;
}

function SomaDigitos($numero){
    $soma = 0;

    while ($numero > 0) {
        $digito = $numero % 10; // pega o último dígito
        $soma += $digito;       // soma o dígito
        $numero = $numero / 10; // remove o último dígito
    }

    return $soma;
}

function Safadometro($dia, $mes, $ano){
   
    $safadeza = Somatorio($mes) + (SomaDigitos($ano) * (50-$dia)) / 10;
    $anjo = 100 - $safadeza;

    return $anjo;

}

$safadeza = 100 - Safadometro($dia,$mes,$ano);
$anjo = Safadometro($dia,$mes,$ano);

print("Você é $anjo% anjo e $safadeza% safadeza.");


