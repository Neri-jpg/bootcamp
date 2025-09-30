<h1><u>Numero Capicua</u></h1>

<fomr method="post" action="">
    Numero :<input type="text" name="numero">
    <br>
    <input type="submit" value="Enviar">
</form>

<br><br><br>

<?php

echo "¿Es capicua? $numero = $reves";
echo ($numero == $reves) ? "Si" : "No";

?>