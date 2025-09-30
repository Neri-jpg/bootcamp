<?php
$edad = 20;
if ($edad >= 18) {
    echo "Eres mayot de edad. Puedes entrar.<br>";
    } else {
    echo "Eres menor de edad. No puedes entrar.<br>";
}

$arma = "espada";
switch ($arma) {
    case "espada":
        echo "Tienes una espada. Puedes luchar cuerpo a cuerpo.<br>";
        break;
    case "arco":
        echo "Tienes un arco. Puedes atacar a distancia.<br>";
        break;
    default:
        echo "No tienes un arma válida. Estás desarmado.<br>";
        break;
}
echo "<br>";

/* ------------------------------------------ */

$calificacion = 85;
if ($calidificacion >= 70) {
    echo "Aprobaste el curso.<br>";
} else {
    echo "No aprobaste el curso.<br>";
}
?>