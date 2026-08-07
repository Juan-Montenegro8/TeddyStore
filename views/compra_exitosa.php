<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Compra Exitosa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <?php include "layout/navbar.php"; ?>

    <div class="container py-5">

        <div class="card shadow border-0 text-center p-5">

            <h1 class="text-success mb-4">

                ✅ ¡Compra realizada!

            </h1>

            <p class="lead">

                Gracias por comprar en TeddyStore.

            </p>

            <h4>

                Pedido #<?= $pedido ?>

            </h4>

            <div class="mt-4">

                <a href="mis_pedidos.php" class="btn btn-primary">

                    Ver mis pedidos

                </a>

                <a href="index.php" class="btn btn-danger">

                    Seguir comprando

                </a>

            </div>

        </div>

    </div>

    <?php include "layout/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>