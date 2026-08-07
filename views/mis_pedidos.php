<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mis Pedidos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <?php include "layout/navbar.php"; ?>

    <div class="container py-5">

        <div class="text-center">

            <h1 class="display-5">

                📦 Mis Pedidos

            </h1>

            <p class="text-muted">

                Aquí aparecerán todas tus compras.

            </p>

        </div>

        <div id="contenedorPedidos">

            <div class="alert alert-info mt-4">

                Aún no hay pedidos para mostrar.

            </div>

        </div>

    </div>

    <?php include "layout/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/mis_pedidos.js"></script>

</body>

</html>