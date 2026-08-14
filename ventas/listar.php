<?php

require_once "../config/conexion.php";

$sql = "SELECT 
            ventas.id,
            productos.nombre,
            ventas.cantidad,
            ventas.precio_unitario,
            ventas.fecha_venta
        FROM ventas
        INNER JOIN productos
        ON ventas.id_producto = productos.id
        ORDER BY ventas.id ASC";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ventas | Sistema de Inventario</title>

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
        max-width: 1200px;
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
        min-width: 800px;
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

    /* CANTIDAD */

    .cantidad {
        font-weight: bold;
        color: #34d399;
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

</head>

<body>

<div class="contenedor">

    <!-- ENCABEZADO -->

    <div class="encabezado">

        <div class="titulo">

            <h1>💰 Ventas</h1>

            <p>Consulta las ventas registradas en tu inventario</p>

        </div>

        <div class="botones">

            <a href="../index.php" class="boton boton-inicio">
                📊 Dashboard
            </a>

            <a href="agregar.php" class="boton boton-agregar">
                ➕ Registrar venta
            </a>

        </div>

    </div>


    <!-- TABLA -->

    <div class="tabla-contenedor">

        <table>

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Fecha de venta</th>

                </tr>

            </thead>

            <tbody>

                <?php while ($venta = $resultado->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo $venta["id"]; ?>
                        </td>

                        <td>
                            <strong>
                                <?php echo $venta["nombre"]; ?>
                            </strong>
                        </td>

                        <td class="cantidad">
                            <?php echo $venta["cantidad"]; ?>
                        </td>

                        <td class="precio">
                            S/ <?php echo number_format($venta["precio_unitario"], 2); ?>
                        </td>

                        <td class="fecha">
                            <?php echo $venta["fecha_venta"]; ?>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>