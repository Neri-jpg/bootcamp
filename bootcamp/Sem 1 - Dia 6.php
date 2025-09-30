<?php
function saludo(){
    echo "Bienvenido al BootCamp, soldado! <br>";
    echo "<br>";
}

function disparar($arma){
    echo "Disparando con $arma... <br>";
    echo "<br>";
}

function sumar($a , $b){
    return $a + $b;
    echo "<br>";
}

saludo();
disparar("Espada Laser");
echo "La suma es: " . sumar(5, 7) . "<br>";
echo "<br>";


/*------------------------------------------------*/

function presentacion($nombre, $rango){
    return "Hola, mi nombre es $nombre y mi rango es $rango. <br>";
}
echo presentacion("Neri", "Sargento");
?>