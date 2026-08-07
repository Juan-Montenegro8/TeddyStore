document.addEventListener("DOMContentLoaded", cargarPedidos);

async function cargarPedidos() {

    const respuesta = await fetch("ajax/mis_pedidos.php");

    const pedidos = await respuesta.json();

    let html = "";

    if (pedidos.length == 0) {

        html = `

        <div class="alert alert-info">

            Aún no tienes pedidos.

        </div>

        `;

        document.getElementById("contenedorPedidos").innerHTML = html;

        return;

    }

    pedidos.forEach(pedido => {

        html += `

        <div class="card shadow-sm mb-4">

            <div class="card-header d-flex justify-content-between">

                <strong>

                    Pedido #${pedido.id}

                </strong>

                <span class="badge bg-primary">

                    ${pedido.estado}

                </span>

            </div>

            <div class="card-body">

                <p>

                    Fecha:
                    ${pedido.fecha}

                </p>

        `;

        pedido.productos.forEach(producto => {

            html += `

            <div class="d-flex align-items-center border-bottom py-2">

                <img

                    src="uploads/productos/${producto.imagen}"

                    width="70"

                    class="rounded me-3">

                <div class="flex-grow-1">

                    <strong>

                        ${producto.nombre}

                    </strong>

                    <br>

                    Cantidad: ${producto.cantidad}

                </div>

                <strong>

                    $${Number(producto.subtotal).toLocaleString("es-CO")}

                </strong>

            </div>

            `;

        });

        html += `

            <div class="text-end mt-3">

                <h5>

                    Total:
                    $${Number(pedido.total).toLocaleString("es-CO")}

                </h5>

            </div>

            </div>

        </div>

        `;

    });

    document.getElementById("contenedorPedidos").innerHTML = html;

}