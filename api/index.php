<?php
$primos = [2, 3, 5, 7, 11, 13, 17, 19, 23, 29];
$suma = array_sum($primos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Primeros 10 Números Primos</title>
</head>
<body>
  <ul>
    <?php foreach ($primos as $indice => $primo): ?>
      <li>#<?php echo $indice + 1; ?>: <strong><?php echo $primo; ?></strong></li>
    <?php endforeach; ?>
  </ul>
  <p>Suma total: <strong><?php echo $suma; ?></strong></p>
</body>
</html>