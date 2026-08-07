document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".ver-producto").forEach(boton => {

        boton.addEventListener("click", () => {

            cargarProducto(boton.dataset.id);

        });

    });

});

let productoActual = null;

async function cargarProducto(id) {

    const respuesta = await fetch("ajax/producto.php?id=" + id);

    const datos = await respuesta.json();

    const producto = datos.producto;

    const relacionados = datos.relacionados;

    document.getElementById("modalImagen").src =
        "uploads/productos/" + producto.imagen;

    document.getElementById("modalNombre").innerHTML =
        producto.nombre;

    document.getElementById("modalPrecio").innerHTML =
        "$" + Number(producto.precio).toLocaleString("es-CO");

    document.getElementById("modalCategoria").innerHTML =
        producto.categoria;

    document.getElementById("modalStock").innerHTML =
        producto.stock;

    document.getElementById("modalDescripcion").innerHTML =
        producto.descripcion;

    productoActual = producto.id;

    document.getElementById("cantidadProducto").value = 1;

    let html = "";

    relacionados.forEach(relacionado => {

        html += `
            <div class="col-md-3 col-6 mb-3">

                <div class="card h-100 shadow-sm">

                    <img
                        src="uploads/productos/${relacionado.imagen}"
                        class="card-img-top"
                        style="height:140px;object-fit:cover;">

                    <div class="card-body text-center">

                        <h6>${relacionado.nombre}</h6>

                        <p class="text-danger fw-bold">

                            $${Number(relacionado.precio).toLocaleString("es-CO")}

                        </p>

                        <button

                            class="btn btn-outline-danger btn-sm verRelacionado"

                            data-id="${relacionado.id}">

                            Ver

                        </button>

                    </div>

                </div>

            </div>
        `;

    });

    document.getElementById("productosRelacionados").innerHTML = html;

    document.querySelectorAll(".verRelacionado").forEach(boton => {

        boton.addEventListener("click", () => {

            cargarProducto(boton.dataset.id);

        });

    });

}

document
    .getElementById("btnAgregarCarrito")
    .addEventListener("click", agregarCarrito);

async function agregarCarrito() {

    if (productoActual == null) {

        return;

    }

    const boton = document.getElementById("btnAgregarCarrito");

    boton.disabled = true;

    let datos = new FormData();

    datos.append("accion", "agregar");

    datos.append("id", productoActual);

    datos.append(
        "cantidad",
        document.getElementById("cantidadProducto").value
    );

    const respuesta = await fetch("ajax/carrito.php", {

        method: "POST",

        body: datos

    });

    const json = await respuesta.json();

    document.getElementById("cantidadCarrito").innerHTML =
        json.cantidad;

    document.getElementById("toastMensaje").innerHTML =
        json.mensaje;

    new bootstrap.Toast(

        document.getElementById("toastCarrito")

    ).show();

    boton.classList.remove("btn-danger");

    boton.classList.add("btn-success");

    boton.innerHTML = "✔ Agregado";

    setTimeout(() => {

        boton.classList.remove("btn-success");

        boton.classList.add("btn-danger");

        boton.innerHTML = "🛒 Agregar al carrito";

        boton.disabled = false;

    }, 2000);

}

document.getElementById("btnMas").addEventListener("click", () => {

    let cantidad = document.getElementById("cantidadProducto");

    cantidad.value++;

});

document.getElementById("btnMenos").addEventListener("click", () => {

    let cantidad = document.getElementById("cantidadProducto");

    if (cantidad.value > 1) {

        cantidad.value--;

    }

});