<?php

require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    $sql = "INSERT INTO productos (nombre, descripcion, precio, stock)
            VALUES ('$nombre', '$descripcion', '$precio', '$stock')";

    if ($conexion->query($sql)) {
        header("Location: listar.php");
        exit;
    } else {
        echo "Error al agregar: " . $conexion->error;
    }
}

?>

<!DOCTYPE html>

<html lang="es">

<head>

```
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Agregar Producto | Sistema de Inventario</title>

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

    .campo input,
    .campo textarea {
        width: 100%;
        padding: 13px;
        background: #111827;
        border: 1px solid #4b5563;
        border-radius: 8px;
        color: white;
        font-size: 15px;
        outline: none;
    }

    .campo input:focus,
    .campo textarea:focus {
        border-color: #60a5fa;
    }

    .campo textarea {
        min-height: 120px;
        resize: vertical;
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

    <h1>➕ Agregar Producto</h1>

    <p>Registra un nuevo producto en tu inventario</p>

</div>


<!-- FORMULARIO -->

<div class="formulario">

    <form method="POST">

        <div class="campo">

            <label for="nombre">
                Nombre del producto
            </label>

            <input
                type="text"
                id="nombre"
                name="nombre"
                placeholder="Ejemplo: Laptop Lenovo"
                required>

        </div>


        <div class="campo">

            <label for="descripcion">
                Descripción
            </label>

            <textarea
                id="descripcion"
                name="descripcion"
                placeholder="Describe el producto..."
                required></textarea>

        </div>


        <div class="campo">

            <label for="precio">
                Precio
            </label>

            <input
                type="number"
                id="precio"
                name="precio"
                step="0.01"
                min="0"
                placeholder="0.00"
                required>

            <span class="ayuda">
                Ingresa el precio en soles.
            </span>

        </div>


        <div class="campo">

            <label for="stock">
                Stock
            </label>

            <input
                type="number"
                id="stock"
                name="stock"
                min="0"
                placeholder="0"
                required>

            <span class="ayuda">
                Cantidad de unidades disponibles.
            </span>

        </div>


        <div class="botones">

            <button
                type="submit"
                class="boton guardar">
                💾 Guardar producto
            </button>

            <a
                href="listar.php"
                class="boton cancelar">
                ← Cancelar
            </a>

        </div>

    </form>

</div>
```

</div>

</body>

</html>
