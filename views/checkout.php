<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <?php include "layout/navbar.php"; ?>

    <div class="container py-5">

        <div class="row g-4 align-items-start">

            <div class="col-lg-8">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                        <h3 class="mb-4">

                            📍 Datos de envío

                        </h3>

                        <form id="formCheckout">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label>Nombre completo</label>

                                    <input type="text" class="form-control" name="nombre"
                                        value="<?= htmlspecialchars($_SESSION["usuario"]["nombre"]) ?>" required>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Correo electrónico</label>

                                    <input type="email" class="form-control" name="email"
                                        value="<?= htmlspecialchars($_SESSION["usuario"]["email"]) ?>" required>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Celular</label>

                                    <input type="text" class="form-control" name="telefono" required>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Departamento</label>

                                    <select class="form-select" name="departamento_id" id="departamento" required>
                                        <option value="">Seleccione un departamento</option>
                                        <?php foreach ($departamentos as $departamento) { ?>

                                            <option value="<?= $departamento["id"] ?>">

                                                <?= htmlspecialchars($departamento["nombre"]) ?>

                                            </option>

                                        <?php } ?>
                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Ciudad / Municipio</label>

                                    <select class="form-select" name="municipio_id" id="municipio" required disabled>
                                        <option value="">Seleccione primero un departamento</option>
                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Barrio</label>

                                    <input type="text" class="form-control" name="barrio" required>

                                </div>

                                <div class="col-12 mb-3">

                                    <label>Dirección</label>

                                    <input type="text" class="form-control" name="direccion" required>

                                </div>

                                <div class="col-12 mb-4">

                                    <label>Observaciones</label>

                                    <textarea class="form-control" name="observaciones" rows="3"></textarea>

                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100" id="btnPagar">
                                    💳 Pagar con Mercado Pago
                                </button>
                            </div>
                        </form>

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                        <h4 class="mb-4">

                            🧾 Resumen del pedido

                        </h4>

                        <?php foreach ($productos as $producto) { ?>

                            <div class="d-flex justify-content-between mb-3">

                                <div>

                                    <strong><?= $producto["nombre"] ?></strong><br>

                                    <small class="text-muted">

                                        Cantidad: <?= $producto["cantidad"] ?>

                                    </small>

                                </div>

                                <div class="text-end">

                                    $<?= number_format($producto["subtotal"], 0, ",", ".") ?>

                                </div>

                            </div>

                        <?php } ?>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <span>Subtotal</span>

                            <span>

                                $<?= number_format($total, 0, ",", ".") ?>

                            </span>

                        </div>

                        <div class="d-flex justify-content-between mt-2">

                            <span>Envío</span>

                            <span id="valorEnvio">
                                $<?= number_format($envio, 0, ",", ".") ?>
                            </span>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between fw-bold fs-5">

                            <span>Total</span>

                            <span class="text-danger" id="totalPagar" data-subtotal="<?= $total ?>">

                                $<?= number_format($totalPagar, 0, ",", ".") ?>

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <?php include "layout/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/checkout.js"></script>

</body>

</html>