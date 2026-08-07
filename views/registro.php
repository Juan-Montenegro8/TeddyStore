<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <?php include "layout/navbar.php"; ?>

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-5">

                <div class="card shadow border-0">

                    <div class="card-body p-5">

                        <h2 class="text-center mb-4">

                            Crear Cuenta

                        </h2>

                        <form id="formRegistro">

                            <div class="mb-3">

                                <label>Nombre</label>

                                <input type="text" name="nombre" class="form-control" required>

                            </div>

                            <div class="mb-3">

                                <label>Correo</label>

                                <input type="email" name="email" class="form-control" required>

                            </div>

                            <div class="mb-4">

                                <label>Contraseña</label>

                                <input type="password" name="password" class="form-control" required>

                            </div>

                            <button class="btn btn-danger w-100">

                                Registrarme

                            </button>

                        </form>

                        <div class="text-center mt-3">

                            <a href="login.php">

                                Ya tengo cuenta

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php include "layout/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/registro.js"></script>

</body>

</html>