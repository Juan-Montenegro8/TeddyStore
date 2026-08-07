<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Productos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <div class="container py-5">

        <?php

        if (isset($_GET["ok"])) {

            ?>

            <div class="alert alert-success">

                Producto registrado correctamente.

            </div>

            <?php

        }

        ?>

        <h2>Nuevo Producto</h2>

        <form action="guardar_producto.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">

                <label>Nombre</label>

                <input type="text" name="nombre" class="form-control" required>

            </div>

            <div class="mb-3">

                <label>Descripción</label>

                <textarea name="descripcion" class="form-control"></textarea>

            </div>

            <div class="mb-3">

                <label>Precio</label>

                <input type="number" name="precio" class="form-control">

            </div>

            <div class="mb-3">

                <label>Stock</label>

                <input type="number" name="stock" class="form-control">

            </div>

            <div class="mb-3">

                <label>Categoría</label>

                <select name="categoria" class="form-select">

                    <?php foreach ($categorias as $categoria) { ?>

                        <option value="<?= $categoria['id'] ?>">

                            <?= $categoria['nombre'] ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label>Imagen</label>

                <input type="file" name="imagen" class="form-control">

            </div>

            <button class="btn btn-success">

                Guardar

            </button>

        </form>

    </div>

</body>

</html>