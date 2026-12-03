<?php
function esPrimo(int $numero): bool
{
    if ($numero < 2) {
        return false;
    }
    if ($numero === 2) {
        return true;
    }
    if ($numero % 2 === 0) {
        return false;
    }
    $limite = (int) sqrt($numero);
    for ($i = 3; $i <= $limite; $i += 2) {
        if ($numero % $i === 0) {
            return false;
        }
    }
    return true;
}

$primos = [];
$candidato = 2;

while (count($primos) < 10) {
    if (esPrimo($candidato)) {
        $primos[] = $candidato;
    }
    $candidato++;
}
?>
