<?php

if(session_status() == PHP_SESSION_NONE){

    session_start();

}

$cantidadCarrito = 0;

if(isset($_SESSION["carrito"])){

    $cantidadCarrito = array_sum($_SESSION["carrito"]);

}

?>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">

    <div class="container">

        <a class="navbar-brand fw-bold fs-3 text-danger" href="index.php">
            🧸 TeddyStore
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-4">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="productos.php">Peluches</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Ofertas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Nosotros</a>
                </li>

            </ul>

            <form class="d-flex ms-auto me-3" action="index.php" method="GET">

                <input
                    class="form-control me-2"
                    type="search"
                    name="buscar"
                    placeholder="Buscar peluche..."
                    value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>">

                <button class="btn btn-outline-danger">

                    Buscar

                </button>

            </form>

            <?php if(isset($_SESSION["usuario"])){ ?>

            <div class="dropdown ms-3">

                <button

                    class="btn btn-outline-dark dropdown-toggle"

                    data-bs-toggle="dropdown">

                    👋 <?=htmlspecialchars($_SESSION["usuario"]["nombre"])?>

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <a class="dropdown-item" href="perfil.php">

                            👤 Mi Perfil

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item" href="mis_pedidos.php">

                            📦 Mis pedidos

                        </a>

                    </li>

                    <?php if($_SESSION["usuario"]["rol"]=="admin"){ ?>

                    <li>

                        <a class="dropdown-item" href="admin/productos.php">

                            ⚙ Panel administrador

                        </a>

                    </li>

                    <?php } ?>

                    <li><hr class="dropdown-divider"></li>

                    <li>

                        <a class="dropdown-item text-danger" href="logout.php">

                            Cerrar sesión

                        </a>

                    </li>

                </ul>

            </div>

            <?php }else{ ?>

            <a

                href="login.php"

                class="btn btn-outline-dark ms-3">

                👤 Ingresar

            </a>

            <?php } ?>

            <a

                href="carrito.php"

                class="btn btn-danger position-relative ms-3">

                🛒

                <span

                    id="cantidadCarrito"

                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">

                    <?=$cantidadCarrito?>

                </span>

            </a>
            <?php if(isset($_SESSION["usuario"])){ ?>

            <div class="dropdown ms-3">

                <button

                    class="btn btn-outline-dark dropdown-toggle"

                    data-bs-toggle="dropdown">

                    👤 <?=htmlspecialchars($_SESSION["usuario"]["nombre"])?>

                </button>

            <ul class="dropdown-menu dropdown-menu-end">

            <li>

            <a class="dropdown-item" href="perfil.php">

            Mi Perfil

            </a>

            </li>

            <li>

            <a class="dropdown-item" href="mis_pedidos.php">

            Mis pedidos

            </a>

            </li>

            <li>

            <hr class="dropdown-divider">

            </li>

            <li>

            <a class="dropdown-item text-danger" href="logout.php">

            Cerrar sesión

            </a>

            </li>

            </ul>

            </div>

            <?php }else{ ?>

            <a

            href="login.php"

            class="btn btn-outline-danger ms-3">

            Ingresar

            </a>

            <?php } ?>
        </div>

    </div>

</nav>