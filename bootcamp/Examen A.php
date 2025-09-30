<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de pedidos con totales y filtro</title>
</head>
<body>
    <!-- Encabezado y descripcion -->
    <h1>Nivel A- Registro de pedidos con totales y filtro (100% español)</h1>
    <p>--Este mini‑sistema usa PHP puro y sesiones como almacén temporal. La tabla refleja como máximo los 10 pedidos más recientes.--</p>
    <br>
    <p>Captura de pedido</p>
    <!-- Formulario para capturar pedidos -->
    <form method="POST">
        <label for="cliente">Cliente:</label>
        <input type="text" name="customer" required>
        <br>

        <label for="producto">Producto:</label>
        <input type="text" name="product" required>
        <br>

        <label for="cantidad">Cantidad:</label>
        <input type="number" name="quantity" min="1" required>
        <br>

        <label for="precio">Precio unitario:</label>
        <input type="number" step="0.01" name="price" min="0.01" required>
        <br>

        <laberl for="descuento">Descuento (%):</laberl>
        <input type="number" step="0.01" name="discount" min="0" max="100" value="0" required>
        <br><br>

        <label for="iva">Aplicar IVA (16%):</label>
        <input type="checkbox" name="iva">
        <br><br>
        <input type="submit" value="Agregar pedido"> PRG activo: tras agregar, redirige para evitar reenvíos.
    </form>
    <br><br>
    <p>Filtrado Por Total Minimo</p>
    <form method="GET">
        <label for="min_total">Mostrar pedido con total ≥</label>
        <input type="number" step="0.01" name="min_total" min="0" value="<?php echo isset($_GET['min_total']) ? htmlspecialchars($_GET['min_total']) : '0'; ?>">
        <input type="submit" value="Aplicar filtro">
        <input type="submit" name="filtro" value="Limpiar filtro">
    </form>
    

    <br><br>
    <strong>Pruebas rápidas sugeridas:</strong>
    <ul>
        <li>P1: precio 120.50, cantidad 3, desc 10, IVA ✓ → verifica total.</li>
        <li>P2: precio 99.99, cantidad 1, desc 0, IVA ✗ → total=99.99.</li>
        <li>Filtro total ≥ 300 → debería ocultar P2 si queda por debajo.</li>
    </ul>
</body>
</html>