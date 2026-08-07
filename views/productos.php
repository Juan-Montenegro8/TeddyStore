<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Productos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <?php include "layout/navbar.php"; ?>

    <div class="container py-5">

        <h1 class="fw-bold mb-5">

            Todos nuestros peluches

        </h1>

        <div class="row mb-5">

            <div class="col-lg-4">

                <input type="text" class="form-control" id="buscar" placeholder="Buscar producto...">

            </div>

            <div class="col-lg-4">

                <select class="form-select" id="categoria">

                    <option value="">

                        Todas las categorías

                    </option>

                    <?php foreach ($categorias as $categoria) { ?>

                        <option value="<?= $categoria["id"] ?>">

                            <?= $categoria["nombre"] ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="col-lg-4">

                <select class="form-select" id="orden">

                    <option value="nombre">

                        Nombre

                    </option>

                    <option value="precio">

                        Precio

                    </option>

                </select>

            </div>

        </div>

        <div class="row" id="contenedorProductos">

        </div>

        <div class="d-flex justify-content-center mt-4" id="paginacion">

        </div>

    </div>

    <?php include "modal/producto.php"; ?>

    <?php include "layout/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/productos.js"></script>
    <script src="assets/js/catalogo.js"></script>
</body>

</html>