<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora basica en PHP</title>
</head>
<body>
<h2>Calculadora basica en PHP</h2>

<!-- Formulario HTML
 - Permite el ingreso de dos números (a y b)
 - Permite seleccionar una operación (suma, resta, multiplicación, división)
 - El formulario se envia usando el método POST
 -->

<form method="POST">
    <!-- Campos de entrada para los números y la operación -->

    <!-- Campo para el primer número -->
    <label for="a">Número 1:</label>
    <input type="number" step="any" name="a" required>
    <br><br>

    <!-- Campo para el segundo número -->
    <label for="b">Número 2:</label>
    <input type="number" step="any" name="b" required>
    <br><br>
    <!-- Campo para seleccionar la operación -->
    <label for="operation">Operación:</label>
    <select name="operation" required>
        <option value="add">Suma (+)</option>
        <option value="subtract">Resta (-)</option>
        <option value="multiply">Multiplicación (*)</option>
        <option value="divide">División (/)</option>
    </select>
    <br><br>

    <!-- Botón para enviar el formulario -->
    <input type="submit" value="Calcular">
</form>

<?php
/**
 * Funcion: calculate
 * ----------------------------------
 * Recibe dos numeros ($a, $b) y una operacion ($operation)
 * Dependiendo del caso realiza la operacion y devuelve el resultado
 * 
 * @param float $a Primer numero
 * @param float $b Segundo numero
 * @param string $operation Operacion a realizar (suma, resta multiplicacion, division)
 * 
 * @return float|string Resultado de la operacion o mensaje de error
 */

function calculate($a, $b, $operation) {
    switch ($operation) {
        case 'add':
            return $a + $b; // Suma
        case 'subtract':
            return $a - $b; // Resta
        case 'multiply':
            return $a * $b;
        case 'divide':
            // Validacion para evitar division por cero
            if ($b == 0) {
                return "Error: División por cero no es permitida.";
            }
            return $a / $b;
        default:
            return "Error: Operación no válida."; // Si no coincide con ninguna operacion
    }
}

/**
 * PROCESO DEL FORMULARIO
 * ----------------------------------
 * - Se ejecuta solo si el formulario ha sido enviado (método POST)
 * - Obtiene los valores de los campos del formulario
 * - Llama a la función calculate para obtener el resultado
 * - Muestra el resultado
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores del formulario
    $a = floatval($_POST['a']);
    $b = floatval($_POST['b']);
    $operation = $_POST['operation'];

    // Calcular el resultado
    $result = calculate($a, $b, $operation);

    // Mostrar el resultado
    echo "<h3>Resultado: $result</h3>";
}
?>
</body>
</html>