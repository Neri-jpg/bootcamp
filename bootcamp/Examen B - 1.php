<h1><u>Tarifa Electrica</u></h1>
<form method="post" action="">
    Conusmo de kWh: <input type="text" name="numero">
    <br>
    <input type="submit" value="Enviar">
</form>
<br><br>
<?php
if ($_POST) {
    $numero = trim($_POST["numero"]);

    if (!is_numeric($numero) || $numero < 0) {
    } else {
        if ($numero <= 150) {
            $tarifa = $numero * 0.80;
        } else
        
        if ($numero <= 300) {
            $tarifa = (100 * 0.10) + (($numero - 100) * 1.00);
        } else

        if ($numero < 300) {
            $tarifa = (100 * 0.80) + (200 * 1.00) + (($numero - 300) * 1.20);
        } else {
            $tarifa = (100 * 0.80) + (200 * 1.00) + (200 * 1.00) + (($numero - 300) * 1.20);
        }
    }
}

echo "Consumo de kWh: $numero kWh";
echo "<br><br>";
echo "Tarifa por kWh:  (0–150: $0.80), (151–300: $1.00), (>300: $1.20)";
echo "<br><br>";
echo "Tarifa aplicada: $$tarifa";
?>