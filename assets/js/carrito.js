document.addEventListener("DOMContentLoaded", () => {

    cargarCarrito();

});

async function cargarCarrito() {

    const datos = new FormData();

    datos.append("accion", "listar");

    const respuesta = await fetch("ajax/carrito.php", {

        method: "POST",

        body: datos

    });

    const json = await respuesta.json();

    document.getElementById("cantidadCarrito").innerHTML =
        json.cantidad;

    let html = "";

    if (json.productos.length == 0) {

        html = `

            <div class="alert alert-warning">

                Tu carrito está vacío.

            </div>

            <a href="index.php" class="btn btn-danger">

                Seguir comprando

            </a>

        `;

        document.getElementById("contenidoCarrito").innerHTML = html;

        return;

    }

    html = `

    <div class="table-responsive">

    <table class="table align-middle">

    <thead>

    <tr>

        <th>Imagen</th>

        <th>Producto</th>

        <th>Precio</th>

        <th>Cantidad</th>

        <th>Subtotal</th>

        <th></th>

    </tr>

    </thead>

    <tbody>

    `;

    json.productos.forEach(producto => {

        html += `

        <tr>

            <td width="120">

                <img src="uploads/productos/${producto.imagen}" class="img-fluid rounded">

            </td>

            <td>${producto.nombre}</td>

            <td>$${Number(producto.precio).toLocaleString("es-CO")}</td>

            <td>

                <div class="d-flex gap-2">

                    <button class="btn btn-outline-danger menos" data-id="${producto.id}">

                        -

                    </button>

                    <span class="pt-2">

                        ${producto.cantidad}

                    </span>

                    <button class="btn btn-outline-success mas" data-id="${producto.id}">

                        +

                    </button>

                </div>

            </td>

            <td>

                $${Number(producto.subtotal).toLocaleString("es-CO")}

            </td>

            <td>

                <button class="btn btn-danger borrar" data-id="${producto.id}">

                    Eliminar

                </button>

            </td>

        </tr>

        `;

    });

    html += `

    </tbody>

    </table>

    </div>

    <div class="text-end">

        <h3>

            Total: $${Number(json.total).toLocaleString("es-CO")}

        </h3>

        <button

            id="btnFinalizarCompra"

            class="btn btn-success btn-lg">

            Finalizar compra

        </button>

    </div>

    `;

    document.getElementById("contenidoCarrito").innerHTML = html;

    eventos();

}

function eventos() {

    document.querySelectorAll(".mas").forEach(boton => {

        boton.onclick = () => actualizar("sumar", boton.dataset.id);

    });

    document.querySelectorAll(".menos").forEach(boton => {

        boton.onclick = () => actualizar("restar", boton.dataset.id);

    });

    document.querySelectorAll(".borrar").forEach(boton => {

        boton.onclick = () => actualizar("eliminar", boton.dataset.id);

    });

}

async function actualizar(accion, id) {

    const datos = new FormData();

    datos.append("accion", accion);

    datos.append("id", id);

    await fetch("ajax/carrito.php", {

        method: "POST",

        body: datos

    });

    cargarCarrito();

}

document.addEventListener("click", (e) => {

    if (e.target.id == "btnFinalizarCompra") {

        window.location = "checkout.php";

    }

});

async function finalizarCompra() {

    const boton = document.getElementById("btnFinalizarCompra");

    boton.disabled = true;

    boton.innerHTML = "Procesando...";

    const respuesta = await fetch(

        "ajax/finalizar_compra.php",

        {

            method: "POST"

        }

    );

    const json = await respuesta.json();

    document.getElementById("toastMensaje").innerHTML =
        json.mensaje;

    new bootstrap.Toast(

        document.getElementById("toastCarrito")

    ).show();

    if (json.ok) {

        document.getElementById("cantidadCarrito").innerHTML = 0;

        setTimeout(() => {

            window.location = "compra_exitosa.php";

        }, 1500);

    } else {

        boton.disabled = false;

        boton.innerHTML = "Finalizar compra";

    }

}