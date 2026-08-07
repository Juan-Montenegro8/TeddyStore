<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Productos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <div class="container py-5">

        <div class="d-flex justify-content-between mb-4">

            <h2>

                Productos

            </h2>

            <a href="../admin_productos.php" class="btn btn-success">

                Nuevo Producto

            </a>

        </div>

        <table class="table table-hover table-bordered align-middle">

            <thead class="table-dark">

                <tr>

                    <th>Imagen</th>

                    <th>Nombre</th>

                    <th>Categoría</th>

                    <th>Precio</th>

                    <th>Stock</th>

                    <th width="170">

                        Acciones

                    </th>

                </tr>

            </thead>

            <tbody>

                <?php foreach ($productos as $producto) { ?>

                    <tr>

                        <td width="120">

                            <img src="../uploads/productos/<?= $producto['imagen'] ?>" width="80">

                        </td>

                        <td>

                            <?= $producto['nombre'] ?>

                        </td>

                        <td>

                            <?= $producto['categoria'] ?>

                        </td>

                        <td>

                            $<?= number_format($producto['precio'], 0, ",", ".") ?>

                        </td>

                        <td>

                            <?= $producto['stock'] ?>

                        </td>

                        <td>

                            <a href="../admin/editar_producto.php?id=<?= $producto['id'] ?>" class="btn btn-warning">

                                Editar

                            </a>

                            <a href="../admin/eliminar_producto.php?id=<?= $producto['id'] ?>" class="btn btn-danger"
                                onclick="return confirm('¿Eliminar este producto?')">

                                Eliminar

                            </a>

                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</body>

</html>