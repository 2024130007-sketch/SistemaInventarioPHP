<?php

require_once "../config/conexion.php";

// Obtener productos
$sql_productos = "SELECT id, nombre, precio, stock FROM productos ORDER BY nombre";
$resultado_productos = $conexion->query($sql_productos);

// Registrar venta
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_producto = $_POST["id_producto"];
    $cantidad = $_POST["cantidad"];

    // Buscar precio y stock del producto
    $sql_producto = "SELECT precio, stock FROM productos WHERE id = ?";
    $stmt_producto = $conexion->prepare($sql_producto);
    $stmt_producto->bind_param("i", $id_producto);
    $stmt_producto->execute();

    $resultado = $stmt_producto->get_result();
    $producto = $resultado->fetch_assoc();

    if (!$producto) {
        die("El producto no existe.");
    }

    if ($cantidad <= 0) {
        die("La cantidad debe ser mayor que 0.");
    }

    if ($cantidad > $producto["stock"]) {
        die("No hay suficiente stock disponible.");
    }

    $precio_unitario = $producto["precio"];

    // Insertar la venta
    $sql_venta = "INSERT INTO ventas 
                  (id_producto, cantidad, precio_unitario)
                  VALUES (?, ?, ?)";

    $stmt_venta = $conexion->prepare($sql_venta);
    $stmt_venta->bind_param(
        "iid",
        $id_producto,
        $cantidad,
        $precio_unitario
    );

    if ($stmt_venta->execute()) {

        // Descontar stock
        $sql_stock = "UPDATE productos 
                      SET stock = stock - ?
                      WHERE id = ?";

        $stmt_stock = $conexion->prepare($sql_stock);
        $stmt_stock->bind_param("ii", $cantidad, $id_producto);
        $stmt_stock->execute();

        echo "<p style='color: green;'>Venta registrada correctamente.</p>";

    } else {
        echo "<p style='color: red;'>Error al registrar la venta.</p>";
    }
}

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registrar Venta | Sistema de Inventario</title>

<style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: #111827;
        color: #ffffff;
        min-height: 100vh;
    }

    .contenedor {
        max-width: 800px;
        margin: auto;
        padding: 35px;
    }

    /* ENCABEZADO */

    .encabezado {
        margin-bottom: 30px;
    }

    .encabezado h1 {
        font-size: 30px;
        margin-bottom: 8px;
    }

    .encabezado p {
        color: #9ca3af;
    }

    /* FORMULARIO */

    .formulario {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 12px;
        padding: 30px;
    }

    .campo {
        margin-bottom: 22px;
    }

    .campo label {
        display: block;
        margin-bottom: 8px;
        color: #d1d5db;
        font-weight: bold;
    }

    .campo select,
    .campo input {
        width: 100%;
        padding: 13px;
        background: #111827;
        border: 1px solid #4b5563;
        border-radius: 8px;
        color: white;
        font-size: 15px;
        outline: none;
    }

    .campo select:focus,
    .campo input:focus {
        border-color: #60a5fa;
    }

    .ayuda {
        display: block;
        margin-top: 6px;
        color: #9ca3af;
        font-size: 13px;
    }

    /* BOTONES */

    .botones {
        display: flex;
        gap: 12px;
        margin-top: 10px;
    }

    .boton {
        padding: 13px 20px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 15px;
        font-weight: bold;
        text-align: center;
    }

    .guardar {
        background: #2563eb;
        color: white;
    }

    .guardar:hover {
        background: #1d4ed8;
    }

    .cancelar {
        background: #374151;
        color: white;
    }

    .cancelar:hover {
        background: #4b5563;
    }

    /* MENSAJES */

    .mensaje-exito {
        background: #064e3b;
        border: 1px solid #10b981;
        color: #d1fae5;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .mensaje-error {
        background: #7f1d1d;
        border: 1px solid #ef4444;
        color: #fee2e2;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    /* RESPONSIVE */

    @media (max-width: 600px) {

        .contenedor {
            padding: 20px;
        }

        .formulario {
            padding: 20px;
        }

        .botones {
            flex-direction: column;
        }

        .boton {
            width: 100%;
        }

    }

</style>

</head>

<body>

<div class="contenedor">

    <!-- ENCABEZADO -->

    <div class="encabezado">

        <h1>💰 Registrar Venta</h1>

        <p>Registra una nueva venta y actualiza automáticamente el stock</p>

    </div>


    <!-- FORMULARIO -->

    <div class="formulario">

        <form method="POST">

            <div class="campo">

                <label for="id_producto">
                    Producto
                </label>

                <select
                    name="id_producto"
                    id="id_producto"
                    required>

                    <option value="">
                        Seleccione un producto
                    </option>

                    <?php while ($producto = $resultado_productos->fetch_assoc()) { ?>

                        <option value="<?php echo $producto["id"]; ?>">

                            <?php echo $producto["nombre"]; ?>

                            - S/ <?php echo number_format($producto["precio"], 2); ?>

                            - Stock disponible:
                            <?php echo $producto["stock"]; ?>

                        </option>

                    <?php } ?>

                </select>

                <span class="ayuda">
                    Selecciona el producto que deseas registrar como vendido.
                </span>

            </div>


            <div class="campo">

                <label for="cantidad">
                    Cantidad
                </label>

                <input
                    type="number"
                    id="cantidad"
                    name="cantidad"
                    min="1"
                    placeholder="Ingrese la cantidad"
                    required>

                <span class="ayuda">
                    La cantidad no puede superar el stock disponible.
                </span>

            </div>


            <div class="botones">

                <button
                    type="submit"
                    class="boton guardar">
                    💾 Registrar venta
                </button>

                <a
                    href="listar.php"
                    class="boton cancelar">
                    ← Ver ventas
                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>