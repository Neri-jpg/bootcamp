<?php
// login.php
session_start();
if ($_POST) {
    $_SESSION['usuario'] = $_POST['nombre'];
    echo "Bienvenido, " . $_SESSION['usuario'];
}
?>

<form method="post" action="">
    Nombre: <input type="text" name="nombre" required>
    <input type="submit" value="Entrar">
</form>

<?php
// Pagina.php
session_start();
if (isset($_SESSION['usuario'])) {
    echo "Hola, " . $_SESSION['usuario'];
    echo '<form method="post" action="logout.php" style="display:inline;">
            <button type="submit">Cerrar sesión</button>
          </form>';
} else {
    echo "Acceso denegado.";
}
?>


