<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reto de pasteles</title>
    <link rel="stylesheet" href="Reto Pastel.css">
</head>
<body>
    <div class="header">
        <h1>Constructor de pasteles (Basicos)</h1>
    </div>
        <form method="POST">
            <label for="options"><b>Base (Sabor del pastel):</b></label>
            <select name="options" required>
                <option value="1">Limon</option>
                <option value="2">Vainilla</option>
                <option value="3">Chocolate</option>
                <option value="4">Terciopelo Rojo</option>
                <option value="5">Zanahoria</option>
            </select>
            <br><br>

            <div class="divider"></div>
            <label for="stuffed"><b>Relleno</b></label>
            <select name="stuffed" required>
                <option value="1">Mermelada de fresa</option>
                <option value="2">Ganacha de chocolate</option>
                <option value="3">Crema de limon</option>
                <option value="4">Crema batida</option>
            </select>
            <br><br>

            <label for="frosting"><b>Cubierta:</b></label>
            <select name="frosting" required>
                <option value="1">Crema de mantequilla</option>
                <option value="2">Cobertura de chocolate</option>
                <option value="3">Queso crema</option>
                <option value="4">Glaseado de limon</option>
            </select>
            <br><br>

            <label for="decorations"><b>Decoraciones adicionales:</b></label><br>
            <input type="checkbox" name="decorations[]" value="sprinkles">Chispas de colores<br>
            <input type="checkbox" name="decorations[]" value="fruit">Frutos rojos<br>
            <input type="checkbox" name="decorations[]" value="chocolate_shavings">Coco rayado<br>
            <br>

            <input type="submit" value="Construir pastel">
            <input type="reset" value="Restablecer opciones"> 
        </form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores del formulario
    $base = $_POST['options'];
    $relleno = $_POST['stuffed'];
    $cubierta = $_POST['frosting'];
    $decoraciones = isset($_POST['decorations']) ? $_POST['decorations'] : [];

    // Función para mapear las opciones a sus nombres
    function getOptionName($type, $value) {
        $options = [
            'base' => [
                1 => 'Limon',
                2 => 'Vainilla',
                3 => 'Chocolate',
                4 => 'Terciopelo Rojo',
                5 => 'Zanahoria'
            ],
            'stuffed' => [
                1 => 'Mermelada de fresa',
                2 => 'Ganacha de chocolate',
                3 => 'Crema de limon',
                4 => 'Crema batida'
            ],
            'frosting' => [
                1 => 'Crema de mantequilla',
                2 => 'Cobertura de chocolate',
                3 => 'Queso crema',
                4 => 'Glaseado de limon'
            ],
            'decorations' => [
                'sprinkles' => 'Chispas de colores',
                'fruit' => 'Frutos rojos',
                'chocolate_shavings' => 'Coco rayado'
            ]
        ];
        return $options[$type][$value] ?? 'Opción desconocida';
    }

    // Mostrar el contenido del pastel
    echo "<h2>Tu pastel personalizado:</h2>";
    echo "<p><strong>Base:</strong> " . getOptionName('base', $base) . "</p>";
    echo "<p><strong>Relleno:</strong> " . getOptionName('stuffed', $relleno) . "</p>";
    echo "<p><strong>Cubierta:</strong> " . getOptionName('frosting', $cubierta) . "</p>";

    if (!empty($decoraciones)) {
        echo "<p><strong>Decoraciones adicionales:</strong></p><ul>";
        foreach ($decoraciones as $decoration) {
            echo "<li>" . getOptionName('decorations', $decoration) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p><strong>Decoraciones adicionales:</strong> Ninguna</p>";
    }
}
?>
</body>
</html>