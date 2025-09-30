<form method="post" enctype="multipart/form-data">
    Foto: <input type="file" name="foto"><br>
    <input type="submit" value="Subir">
</form>

<?php
if ($_FILES) {
    $destino = "uploads/" . basename($_FILES['foto']['name']);
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
        echo "Archivo subido con éxito:";
    } else {
        echo "Error al subir el archivo.";
    }
}
?>