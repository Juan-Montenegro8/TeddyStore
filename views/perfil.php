<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Mi Perfil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <?php include "layout/navbar.php"; ?>

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card shadow border-0">

                    <div class="card-body p-5">

                        <h2 class="mb-4 text-center">

                            👤 Mi Perfil

                        </h2>

                        <form id="formPerfil">

                            <input type="hidden" name="id" value="<?= $usuario["id"] ?>">

                            <div class="mb-3">

                                <label>Nombre</label>

                                <input type="text" name="nombre" class="form-control" value="<?= $usuario["nombre"] ?>"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label>Correo</label>

                                <input type="email" class="form-control" value="<?= $usuario["email"] ?>" readonly>

                            </div>

                            <div class="mb-3">

                                <label>Teléfono</label>

                                <input type="text" name="telefono" class="form-control"
                                    value="<?= $usuario["telefono"] ?>">

                            </div>

                            <div class="mb-3">

                                <label>Ciudad</label>

                                <input type="text" name="ciudad" class="form-control" value="<?= $usuario["ciudad"] ?>">

                            </div>

                            <div class="mb-4">

                                <label>Dirección</label>

                                <input type="text" name="direccion" class="form-control"
                                    value="<?= $usuario["direccion"] ?>">

                            </div>

                            <button class="btn btn-danger w-100">

                                Guardar cambios

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php include "layout/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/perfil.js"></script>

</body>

</html>