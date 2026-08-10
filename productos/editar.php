<?php

require_once "../config/conexion.php";

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    $sql = "UPDATE productos SET
            nombre = '$nombre',
            descripcion = '$descripcion',
            precio = '$precio',
            stock = '$stock'
            WHERE id = $id";

    if ($conexion->query($sql)) {
        header("Location: listar.php");
        exit;
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
}

$sql = "SELECT * FROM productos WHERE id = $id";

$resultado = $conexion->query($sql);

$producto = $resultado->fetch_assoc();

?>

<!DOCTYPE html>

<html lang="es">

<head>

```
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Editar Producto | Sistema de Inventario</title>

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

    /* INFORMACIÓN DEL PRODUCTO */

    .info {
        background: #111827;
        border: 1px solid #374151;
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 25px;
        color: #9ca3af;
        font-size: 14px;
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

    <h1>✏️ Editar Producto</h1>

    <p>Actualiza la información del producto</p>

</div>


<!-- FORMULARIO -->

<div class="formulario">

    <div class="info">

        📦 Editando producto ID:
        <strong><?php echo $producto["id"]; ?></strong>

    </div>


    <form method="POST">

        <div class="campo">

            <label for="nombre">
                Nombre del producto
            </label>

            <input
                type="text"
                id="nombre"
                name="nombre"
                value="<?php echo $producto["nombre"]; ?>"
                required>

        </div>


        <div class="campo">

            <label for="descripcion">
                Descripción
            </label>

            <textarea
                id="descripcion"
                name="descripcion"
                required><?php echo $producto["descripcion"]; ?></textarea>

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
                value="<?php echo $producto["precio"]; ?>"
                required>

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
                value="<?php echo $producto["stock"]; ?>"
                required>

        </div>


        <div class="botones">

            <button
                type="submit"
                class="boton guardar">
                💾 Guardar cambios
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
