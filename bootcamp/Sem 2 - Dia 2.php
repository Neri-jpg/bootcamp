<form method = "post" action = "procesar.php">
    Nombre: <input type = "text" name = "Nombre">
    Rango: <input type = "text" name = "Rango">
    <input type = "submit" value = "Enviar">
</form>

<?php // procesar.php
$Nombre = $_POST['Nombre'];
$Rango = $_POST['Rango'];

echo "Soldado $Nombre con rango $Rango registrado.";


/*-----------------------------------------------------*/

?>
<br><br><br>

<form method = "post" action = "process.php">
    Nombre: <input type = "text" name = "Name">
    Edad: <input type = "text" name = "Age">
    Arma: <input type = "text" name = "Arm">
    <input type = "submit" value = "Enviar">
</form>

<?php // process.php
$Name = $_POST['Name'];
$Age = $_POST['Age'];
$Arm = $_POST['Arm'];

echo "Soldado: $Name <br>";
echo "Edad: $Age años <br>";
echo "Arma favorita: $Arm <br>";
echo "Registro completado.";
?>