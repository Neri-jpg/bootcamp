<?php
$a = 10;
$b = 3;

echo "Suma: " . ($a + $b) . "<br>";
echo "Resta: " . ($a - $b) . "<br>";
echo "Multiplicación: " . ($a * $b) . "<br>";
echo "División: " . ($a / $b) . "<br>";
echo "Módulo: " . ($a % $b) . "<br>";

echo ($a > $b) ? "A es mayor <br>" : "B es mayor o iual <br>";
echo ($a == 10) ? "A es igual a 10 <br>" : "A no es 10 <br>";
echo "<br>";

$cond1 = true;
$cond2 = false;

echo ($cond1 && $cond2) ? "Ambas son verdaderas <br>" : "No son verdaderas <br>";
echo ($cond1 || $cond2) ? "Al menos una es verdadera <br>" : "Ninguna es verdadera <br>";
echo "<br>";


/* ------------------------------------------ */

$base = 5;
$altura = 10;
$area = ($base * $altura);
echo "Área del rectángulo: " . $area . "<br>";
?>