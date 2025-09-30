<?php
// Arregla indexado
$armas = ["Espada", "Arco", "Hacha"];
echo "Arma 1: " . $armas[0] . "<br>";

// Arreglo asociativo
$soldado = [
    "nombre" => "Hector",
    "rango" => "Capitán",
    "edad" => 35
];
echo "Nombre: " . $soldado["nombre"] . "<br>";

// Arreglo multidimensional
$peloton = [
    ["nombre" => "Hector", "rango" => "Capitán", "edad" => 35],
    ["nombre" => "Ares", "rango" => "Soldado", "edad" => 28]
];
echo "Primer soldado: " . $peloton[0]["nombre"];

/* ------------------------------------------ */





?>