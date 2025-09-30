<h1><u>Suma De Multiplos de 3 y 5</u></h1>

Entrada
<br><br>
<form method="post" action="">
    Numero Entero ≥ 1: <input type="text" name="numero">
<br><br>
    <input type="submit" value="Enviar">
</form>
<br><br>
<?php
if ($_POST) {
    $numero = trim($_POST["numero"]);

    if (!is_numeric($numero) || $numero < 1) {
    } else {
        $suma = 0;
        for ($i = 1; $i < $numero; $i++) {
            if ($i % 3 == 0 || $i % 5 == 0) {
                $suma += $i;
            }
        }
        echo "Suma: $suma";
    }
}
?>
