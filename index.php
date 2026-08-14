<?php

require_once "config/conexion.php";

// Total de productos
$sqlProductos = "SELECT COUNT(*) AS total FROM productos";
$resultadoProductos = $conexion->query($sqlProductos);
$totalProductos = $resultadoProductos->fetch_assoc()["total"];

// Stock total
$sqlStock = "SELECT SUM(stock) AS total FROM productos";
$resultadoStock = $conexion->query($sqlStock);
$totalStock = $resultadoStock->fetch_assoc()["total"] ?? 0;

// Valor total del inventario
$sqlValor = "SELECT SUM(precio * stock) AS total FROM productos";
$resultadoValor = $conexion->query($sqlValor);
$valorInventario = $resultadoValor->fetch_assoc()["total"] ?? 0;

// Productos con poco stock
$sqlBajoStock = "SELECT COUNT(*) AS total FROM productos WHERE stock <= 5";
$resultadoBajoStock = $conexion->query($sqlBajoStock);
$bajoStock = $resultadoBajoStock->fetch_assoc()["total"];

// Total de ventas
$sqlVentas = "SELECT COUNT(*) AS total FROM ventas";
$resultadoVentas = $conexion->query($sqlVentas);
$totalVentas = $resultadoVentas->fetch_assoc()["total"];

// Últimas ventas
$sqlUltimasVentas = "SELECT 
                        ventas.id,
                        productos.nombre,
                        ventas.cantidad,
                        ventas.precio_unitario,
                        ventas.fecha_venta
                     FROM ventas
                     INNER JOIN productos
                     ON ventas.id_producto = productos.id
                     ORDER BY ventas.id DESC
                     LIMIT 5";

$resultadoUltimasVentas = $conexion->query($sqlUltimasVentas);

// Productos recientes
$sqlRecientes = "SELECT * FROM productos ORDER BY fecha_registro DESC LIMIT 5";
$resultadoRecientes = $conexion->query($sqlRecientes);

?>

<!DOCTYPE html>

<html lang="es">

<head>

```
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sistema de Inventario</title>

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
    }

    .contenedor {
        display: flex;
        min-height: 100vh;
    }

    /* MENÚ LATERAL */

    .sidebar {
        width: 240px;
        background: #1f2937;
        padding: 25px 20px;
    }

    .logo {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 40px;
    }

    .logo span {
        color: #60a5fa;
    }

    .menu {
        list-style: none;
    }

    .menu li {
        margin-bottom: 12px;
    }

    .menu a {
        display: block;
        padding: 13px 15px;
        color: #d1d5db;
        text-decoration: none;
        border-radius: 8px;
    }

    .menu a:hover {
        background: #374151;
        color: #ffffff;
    }

    /* CONTENIDO */

    .contenido {
        flex: 1;
        padding: 35px;
    }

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

    /* TARJETAS */

    .tarjetas {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 35px;
    }

    .tarjeta {
        background: #1f2937;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #374151;
    }

    .icono {
        font-size: 28px;
        margin-bottom: 15px;
    }

    .tarjeta h3 {
        color: #9ca3af;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .tarjeta .numero {
        font-size: 28px;
        font-weight: bold;
    }

    /* TABLA */

    .seccion {
        background: #1f2937;
        border-radius: 12px;
        padding: 25px;
        border: 1px solid #374151;
    }

    .seccion h2 {
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #374151;
    }

    th {
        color: #9ca3af;
        font-size: 14px;
    }

    td {
        color: #e5e7eb;
    }

    .boton {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 18px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 8px;
    }

    .boton:hover {
        background: #1d4ed8;
    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {

        .tarjetas {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media (max-width: 700px) {

        .contenedor {
            flex-direction: column;
        }

        .sidebar {
            width: 100%;
        }

        .tarjetas {
            grid-template-columns: 1fr;
        }

        .contenido {
            padding: 20px;
        }

    }

</style>
```

</head>

<body>

<div class="contenedor">

```
<!-- MENÚ LATERAL -->

<aside class="sidebar">

    <div class="logo">
        📦 <span>Inventario</span>
    </div>

    <ul class="menu">

    <li>
        <a href="index.php">📊 Dashboard</a>
    </li>

    <li>
        <a href="productos/listar.php">📦 Productos</a>
    </li>

    <li>
        <a href="productos/agregar.php">➕ Agregar producto</a>
    </li>

    <li>
        <a href="ventas/listar.php">💰 Ventas</a>
    </li>

    <li>
        <a href="ventas/agregar.php">➕ Registrar venta</a>
    </li>

</ul>

</aside>


<!-- CONTENIDO PRINCIPAL -->

<main class="contenido">

    <div class="encabezado">

        <h1>Dashboard</h1>

        <p>Resumen general de tu inventario</p>

    </div>


    <!-- TARJETAS -->

    <div class="tarjetas">

        <div class="tarjeta">

            <div class="icono">📦</div>

            <h3>Total de productos</h3>

            <div class="numero">
                <?php echo $totalProductos; ?>
            </div>

        </div>


        <div class="tarjeta">

            <div class="icono">📊</div>

            <h3>Stock disponible</h3>

            <div class="numero">
                <?php echo $totalStock; ?>
            </div>

        </div>


        <div class="tarjeta">

            <div class="icono">💰</div>

            <h3>Valor del inventario</h3>

            <div class="numero">
                S/ <?php echo number_format($valorInventario, 2); ?>
            </div>

        </div>


        <div class="tarjeta">

            <div class="icono">⚠️</div>

            <h3>Stock bajo</h3>

            <div class="numero">
                <?php echo $bajoStock; ?>
            </div>

        </div>

        <div class="tarjeta">

            <div class="icono">💰</div>

            <h3>Total de ventas</h3>

            <div class="numero">
                <?php echo $totalVentas; ?>
            </div>

        </div>

    </div>


    <!-- PRODUCTOS RECIENTES -->

    <div class="seccion">

        <h2>📦 Productos recientes</h2>

        <table>

            <tr>

                <th>Producto</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Fecha</th>

            </tr>

            <?php while ($producto = $resultadoRecientes->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo $producto["nombre"]; ?>
                    </td>

                    <td>
                        S/ <?php echo number_format($producto["precio"], 2); ?>
                    </td>

                    <td>
                        <?php echo $producto["stock"]; ?>
                    </td>

                    <td>
                        <?php echo $producto["fecha_registro"]; ?>
                    </td>

                </tr>

            <?php } ?>

        </table>

        <a href="productos/listar.php" class="boton">
            Ver todos los productos →
        </a>

    </div>

    <div class="seccion">

        <h2>💰 Últimas ventas</h2>

        <table>

            <tr>

                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Fecha</th>

            </tr>

            <?php while ($venta = $resultadoUltimasVentas->fetch_assoc()) { ?>

                <tr>

                    <td>
                        <?php echo $venta["nombre"]; ?>
                    </td>

                    <td>
                        <?php echo $venta["cantidad"]; ?>
                    </td>

                    <td>
                        S/ <?php echo number_format($venta["precio_unitario"], 2); ?>
                    </td>

                    <td>
                        <?php echo $venta["fecha_venta"]; ?>
                    </td>

                </tr>

            <?php } ?>

        </table>

        <a href="ventas/listar.php" class="boton">
            Ver todas las ventas →
        </a>

    </div>

</main>
```

</div>

</body>

</html>
