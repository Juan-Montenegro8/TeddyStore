document.addEventListener("DOMContentLoaded", cargar);

async function cargar() {

    const respuesta = await fetch("../ajax/admin_pedidos.php");

    const pedidos = await respuesta.json();

    let html = "";

    pedidos.forEach(pedido => {

        html += `

        <tr>

            <td>${pedido.id}</td>

            <td>${pedido.cliente}</td>

            <td>$${Number(pedido.total).toLocaleString("es-CO")}</td>

            <td width="220">

                <select
                    class="form-select estado ${colorEstado(pedido.estado)}"
                    data-id="${pedido.id}">

                    <option ${pedido.estado == "Pendiente" ? "selected" : ""}>Pendiente</option>

                    <option ${pedido.estado == "Pagado" ? "selected" : ""}>Pagado</option>

                    <option ${pedido.estado == "Enviado" ? "selected" : ""}>Enviado</option>

                    <option ${pedido.estado == "Entregado" ? "selected" : ""}>Entregado</option>

                    <option ${pedido.estado == "Cancelado" ? "selected" : ""}>Cancelado</option>

                </select>

            </td>

            <td>${pedido.fecha}</td>

        </tr>

        `;

    });

    document.getElementById("tablaPedidos").innerHTML = html;

}

document.addEventListener("change", async (e) => {

    if (!e.target.classList.contains("estado")) {

        return;

    }

    const datos = new FormData();

    datos.append("id", e.target.dataset.id);

    datos.append("estado", e.target.value);

    await fetch("../ajax/actualizar_estado.php", {

        method: "POST",

        body: datos

    });

});

function colorEstado(estado) {

    switch (estado) {

        case "Pendiente":

            return "border-warning";

        case "Pagado":

            return "border-primary";

        case "Enviado":

            return "border-info";

        case "Entregado":

            return "border-success";

        case "Cancelado":

            return "border-danger";

        default:

            return "";

    }

}