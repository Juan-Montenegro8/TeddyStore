<!-- ==========================
      PRODUCTOS
=========================== -->

<section class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">

            Productos Destacados

        </h2>

        <a href="productos.php" class="btn btn-outline-danger">

            Ver todos

        </a>

    </div>

    <div class="row">

        <?php foreach($productos as $producto){ ?>

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card producto h-100">

                <span class="badge bg-danger position-absolute m-2">

                    Nuevo

                </span>

                <img
                    src="uploads/productos/<?=$producto['imagen']?>"
                    class="card-img-top">

                <div class="card-body text-center">

                    <h5>

                        <?=$producto['nombre']?>

                    </h5>

                    <p class="text-danger fw-bold">

                        $<?=number_format($producto['precio'],0,",",".")?>

                    </p>

                    <button

                    class="btn btn-danger w-100 ver-producto"

                    data-id="<?=$producto['id']?>"

                    data-bs-toggle="modal"

                    data-bs-target="#modalProducto">

                    Ver producto

                    </button>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</section>