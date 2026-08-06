<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Editar Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-5">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h3 class="text-dark">

                Editar Producto

            </h3>

        </div>

        <div class="card-body">

            <form action="actualizar_producto.php" method="POST" enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="id"
                    value="<?=$producto['id']?>">

                <input
                    type="hidden"
                    name="imagen_actual"
                    value="<?=$producto['imagen']?>">

                <div class="mb-3">

                    <label>Nombre</label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        value="<?=$producto['nombre']?>"
                        required>

                </div>

                <div class="mb-3">

                    <label>Descripción</label>

                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="4"><?=$producto['descripcion']?></textarea>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <label>Precio</label>

                        <input
                            type="number"
                            name="precio"
                            class="form-control"
                            value="<?=$producto['precio']?>"
                            required>

                    </div>

                    <div class="col-md-6">

                        <label>Stock</label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            value="<?=$producto['stock']?>"
                            required>

                    </div>

                </div>

                <br>

                <div class="mb-3">

                    <label>Categoría</label>

                    <select
                        name="categoria"
                        class="form-select">

                        <?php foreach($categorias as $categoria){ ?>

                            <option
                                value="<?=$categoria['id']?>"

                                <?php

                                if($categoria["id"]==$producto["categoria_id"]){

                                    echo "selected";

                                }

                                ?>

                            >

                                <?=$categoria["nombre"]?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Imagen Actual</label>

                    <br>

                    <img

                        src="../uploads/productos/<?=$producto['imagen']?>"

                        width="180"

                        class="img-thumbnail">

                </div>

                <div class="mb-3">

                    <label>Nueva Imagen (Opcional)</label>

                    <input

                        type="file"

                        name="imagen"

                        class="form-control">

                </div>

                <button class="btn btn-success">

                    Actualizar Producto

                </button>

                <a

                    href="productos.php"

                    class="btn btn-secondary">

                    Cancelar

                </a>

            </form>

        </div>

    </div>

</div>

</body>

</html>