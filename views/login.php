<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Iniciar Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <script src="https://accounts.google.com/gsi/client" async defer></script>

</head>

<body>

    <?php include "layout/navbar.php"; ?>


    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-5 col-md-7">

                <div class="card shadow border-0">

                    <div class="card-body p-5">

                        <div class="text-center mb-4">

                            <h2 class="fw-bold mb-2">
                                Iniciar sesión
                            </h2>

                            <p class="text-muted mb-0">
                                Entra a tu cuenta de TeddyStore 🧸
                            </p>

                        </div>


                        <!-- GOOGLE -->

                        <div id="g_id_onload"
                            data-client_id="1050924815096-d3g21r0dfg9k6lg6dq5aot7fscc316uo.apps.googleusercontent.com"
                            data-callback="handleGoogleCredential" data-auto_prompt="false">
                        </div>


                        <div class="d-flex justify-content-center">

                            <div class="g_id_signin" data-type="standard" data-size="large" data-theme="outline"
                                data-text="signin_with" data-shape="rectangular" data-logo_alignment="left">
                            </div>

                        </div>


                        <!-- SEPARADOR -->

                        <div class="d-flex align-items-center gap-3 my-4">

                            <hr class="flex-grow-1">

                            <span class="text-muted small">
                                o continúa con correo
                            </span>

                            <hr class="flex-grow-1">

                        </div>


                        <!-- LOGIN NORMAL -->

                        <form id="formLogin">

                            <div class="mb-3">

                                <label class="form-label">
                                    Correo electrónico
                                </label>

                                <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com"
                                    required>

                            </div>


                            <div class="mb-2">

                                <label class="form-label">
                                    Contraseña
                                </label>

                                <input type="password" name="password" class="form-control" placeholder="••••••••"
                                    required>

                            </div>


                            <div class="text-end mb-4">

                                <a href="recuperar.php" class="text-decoration-none small">

                                    ¿Olvidaste tu contraseña?

                                </a>

                            </div>


                            <button type="submit" class="btn btn-danger w-100">

                                Ingresar

                            </button>

                        </form>


                        <!-- REGISTRO -->

                        <div class="text-center mt-4">

                            <span class="text-muted">
                                ¿Aún no tienes una cuenta?
                            </span>

                            <br>

                            <a href="registro.php" class="fw-semibold text-decoration-none">

                                Crear cuenta

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <?php include "layout/footer.php"; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/login.js"></script>

</body>

</html>