<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1">

<title>Recuperar contraseña | TeddyStore</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet">

<link
    rel="stylesheet"
    href="assets/css/style.css">


<?php include "layout/navbar.php"; ?>


<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card shadow border-0">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h2 class="fw-bold">
                            Recuperar contraseña
                        </h2>

                        <p class="text-muted">
                            Ingresa tu correo y te enviaremos
                            un enlace para crear una nueva contraseña.
                        </p>

                    </div>


                    <form id="formRecuperar">

                        <div class="mb-4">

                            <label class="form-label">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="correo@ejemplo.com"
                                required>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-danger w-100"
                            id="btnRecuperar">

                            Enviar enlace

                        </button>

                    </form>


                    <div class="text-center mt-4">

                        <a
                            href="login.php"
                            class="text-decoration-none">

                            ← Volver a iniciar sesión

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<?php include "layout/footer.php"; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/recuperar.js"></script>