<form method="post" action="">
    Nombre: <input type="text" name="nombre"><br>
    Email: <input type="text" name="email"><br>
    <input type="submit" value="Enviar">
</form>

<?php
if ($_POST) {
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);

    if (empty($nombre)) {
        echo "El nombre es obligatorio. <br>";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "El correo no es valido. <br>";
    } else {
        echo "Registro valido: $nombre - $email";
    }
}

/*-----------------------------------------------------*/
?>

<br><br><br>

<form method="post" action="">
    Edad: <input type="text" name="numero"><br>
    <input type="submit" value="Enviar">
</form>

<?php
if ($_POST) {
    $numero = trim($_POST["numero"]);

    if (!is_numeric($numero)) {
        echo "El valor no es un numero. <br>";
    } else {
        if ($numero < 18) {
            echo "Eres menor de edad. <br>";
        } else {
            echo "Eres mayor de edad. <br>";
        }
    }
}