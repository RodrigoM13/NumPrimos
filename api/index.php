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

$suma = array_sum($primos);
$promedio = $suma / count($primos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Primeros 10 Números Primos (Calculados)</title>
</head>
<body>
  <h1>Los primeros 10 números primos</h1>

  <ul>
    <?php foreach ($primos as $indice => $primo): ?>
      <li>#<?php echo $indice + 1; ?>: <strong><?php echo $primo; ?></strong></li>
    <?php endforeach; ?>
  </ul>

  <p>Suma total: <strong><?php echo $suma; ?></strong></p>
  <p>Promedio: <strong><?php echo $promedio; ?></strong></p>
</body>
</html>
