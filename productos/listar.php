<?php

require_once "../config/conexion.php";

$sql = "SELECT * FROM productos ORDER BY id ASC";
$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

```
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Productos | Sistema de Inventario</title>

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
        max-width: 1400px;
        margin: auto;
        padding: 35px;
    }

    /* ENCABEZADO */

    .encabezado {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .titulo h1 {
        font-size: 30px;
        margin-bottom: 8px;
    }

    .titulo p {
        color: #9ca3af;
    }

    /* BOTONES */

    .botones {
        display: flex;
        gap: 10px;
    }

    .boton {
        display: inline-block;
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        color: white;
        font-weight: bold;
    }

    .boton-inicio {
        background: #374151;
    }

    .boton-inicio:hover {
        background: #4b5563;
    }

    .boton-agregar {
        background: #2563eb;
    }

    .boton-agregar:hover {
        background: #1d4ed8;
    }

    /* TABLA */

    .tabla-contenedor {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 12px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    th {
        background: #374151;
        color: #d1d5db;
        padding: 16px;
        text-align: left;
        font-size: 14px;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #374151;
        color: #e5e7eb;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover {
        background: #273449;
    }

    /* PRECIO */

    .precio {
        font-weight: bold;
        color: #60a5fa;
    }

    /* STOCK */

    .stock {
        font-weight: bold;
    }

    .stock-bajo {
        color: #f87171;
    }

    .stock-normal {
        color: #34d399;
    }

    /* ACCIONES */

    .acciones {
        display: flex;
        gap: 8px;
    }

    .editar {
        background: #d97706;
        padding: 8px 12px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        font-size: 13px;
    }

    .editar:hover {
        background: #b45309;
    }

    .eliminar {
        background: #dc2626;
        padding: 8px 12px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        font-size: 13px;
    }

    .eliminar:hover {
        background: #b91c1c;
    }

    /* FECHA */

    .fecha {
        color: #9ca3af;
        font-size: 13px;
    }

    /* RESPONSIVE */

    @media (max-width: 700px) {

        .contenedor {
            padding: 20px;
        }

        .encabezado {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }

        .botones {
            width: 100%;
        }

        .boton {
            flex: 1;
            text-align: center;
        }

    }

</style>
```

</head>

<body>

<div class="contenedor">

```
<!-- ENCABEZADO -->

<div class="encabezado">

    <div class="titulo">

        <h1>📦 Productos</h1>

        <p>Gestiona los productos de tu inventario</p>

    </div>

    <div class="botones">

        <a href="../index.php" class="boton boton-inicio">
            📊 Dashboard
        </a>

        <a href="agregar.php" class="boton boton-agregar">
            ➕ Agregar producto
        </a>

    </div>

</div>


<!-- TABLA -->

<div class="tabla-contenedor">

    <table>

        <thead>

            <tr>

                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Fecha de registro</th>
                <th>Acciones</th>

            </tr>

        </thead>

        <tbody>

            <?php while ($producto = $resultado->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo $producto["id"]; ?>
                    </td>

                    <td>
                        <strong>
                            <?php echo $producto["nombre"]; ?>
                        </strong>
                    </td>

                    <td>
                        <?php echo $producto["descripcion"]; ?>
                    </td>

                    <td class="precio">
                        S/ <?php echo number_format($producto["precio"], 2); ?>
                    </td>

                    <td class="stock">

                        <?php if ($producto["stock"] <= 5) { ?>

                            <span class="stock-bajo">
                                ⚠️ <?php echo $producto["stock"]; ?>
                            </span>

                        <?php } else { ?>

                            <span class="stock-normal">
                                <?php echo $producto["stock"]; ?>
                            </span>

                        <?php } ?>

                    </td>

                    <td class="fecha">
                        <?php echo $producto["fecha_registro"]; ?>
                    </td>

                    <td>

                        <div class="acciones">

                            <a
                                href="editar.php?id=<?php echo $producto["id"]; ?>"
                                class="editar">
                                ✏️ Editar
                            </a>

                            <a
                                href="eliminar.php?id=<?php echo $producto["id"]; ?>"
                                class="eliminar"
                                onclick="return confirm('¿Estás seguro de eliminar este producto?');">
                                🗑️ Eliminar
                            </a>

                        </div>

                    </td>

                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>
```

</div>

</body>

</html>

