<?php
for ($i = 1; $i <= 5; $i++) {
    echo "Soldado en fila numero " . $i . "<br>";
}

$x = 1;
while ($x <= 5) {
    echo "Entrenando soldado " . $x . "<br>";
    $x++;
}

$armas = ["espada", "arco", "lanza"];
foreach ($armas as $arma) {
    echo "Arma disponiible: " . $arma . "<br>";
}
echo "<br>";

/* ------------------------------------------ */

for ($i = 1; $i <= 10; $i++) {
        echo "Numero: " . $i . "<br>";
}
?>