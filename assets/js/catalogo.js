document.addEventListener("DOMContentLoaded", () => {

    cargarProductos();

});
let paginaActual = 1;

const LIMITE = 8;

async function cargarProductos() {

    const buscar = document.getElementById("buscar").value;

    const categoria = document.getElementById("categoria").value;

    const orden = document.getElementById("orden").value;

    const respuesta = await fetch(

        `ajax/productos.php?buscar=${encodeURIComponent(buscar)}&categoria=${categoria}&orden=${orden}&pagina=${paginaActual}`

    );

    const datos = await respuesta.json();

    const productos = datos.productos;

    let html = "";
    if (productos.length == 0) {

        document.getElementById("contenedorProductos").innerHTML = `

            <div class="col-12 text-center py-5">

                <h3>

                    😥 No se encontraron productos

                </h3>

            </div>

        `;

        document.getElementById("paginacion").innerHTML = "";

        return;

    }

    productos.forEach(producto => {

        html += `

        <div class="col-lg-3 col-md-6 mb-4">

            <div class="card producto h-100">

                <span class="badge bg-danger position-absolute m-2">

                    Nuevo

                </span>

                <img
                    src="uploads/productos/${producto.imagen}"
                    class="card-img-top">

                <div class="card-body text-center">

                    <h5>${producto.nombre}</h5>

                    <p class="text-danger fw-bold">

                        $${Number(producto.precio).toLocaleString("es-CO")}

                    </p>

                    <button

                        class="btn btn-danger w-100 ver-producto"

                        data-id="${producto.id}"

                        data-bs-toggle="modal"

                        data-bs-target="#modalProducto">

                        Ver producto

                    </button>

                </div>

            </div>

        </div>

        `;

    });

    document.getElementById("contenedorProductos").innerHTML = html;

    document.querySelectorAll(".ver-producto").forEach(boton => {

        boton.addEventListener("click", () => {

            cargarProducto(boton.dataset.id);

        });

    });

    let paginas = Math.ceil(datos.total / LIMITE);

    let botones = "";

    for (let i = 1; i <= paginas; i++) {

        botones += `

        <button

            class="btn ${i == paginaActual ? "btn-danger" : "btn-outline-danger"} mx-1 pagina"

            data-pagina="${i}">

            ${i}

        </button>

        `;

    }

    document.getElementById("paginacion").innerHTML = botones;

    document.querySelectorAll(".pagina").forEach(boton => {

        boton.addEventListener("click", () => {

            paginaActual = boton.dataset.pagina;

            cargarProductos();

        });

    });

}

document.getElementById("buscar").addEventListener("keyup", () => {

    paginaActual = 1;

    cargarProductos();

});

document.getElementById("categoria").addEventListener("change", () => {

    paginaActual = 1;

    cargarProductos();

});

document.getElementById("orden").addEventListener("change", () => {

    paginaActual = 1;

    cargarProductos();

}); 