document
    .getElementById("formCheckout")
    .addEventListener("submit", iniciarPago);

async function iniciarPago(e) {

    e.preventDefault();

    const boton = document.getElementById("btnPagar");

    boton.disabled = true;

    boton.innerHTML = "Redirigiendo a Mercado Pago...";

    try {

        const formulario =
            document.getElementById("formCheckout");

        const datos =
            new FormData(formulario);

        const respuesta = await fetch(
            "ajax/mercadopago.php",
            {
                method: "POST",
                body: datos
            }
        );

        const json = await respuesta.json();

        if (!json.ok) {

            console.error("Respuesta completa de Mercado Pago:", json);

            throw new Error(
                json.mensaje +
                "\nStatus: " + (json.status || "") +
                "\nDetalle: " + JSON.stringify(json.detalle, null, 2)
            );

        }

        window.location.href = json.url;

    } catch (error) {

        console.error(error);

        alert(error.message);

        boton.disabled = false;

        boton.innerHTML =
            "💳 Pagar con Mercado Pago";

    }

}

const departamento = document.getElementById("departamento");
const municipio = document.getElementById("municipio");

departamento.addEventListener("change", async () => {

    const departamentoId = departamento.value;

    municipio.innerHTML = `
        <option value="">
            Cargando municipios...
        </option>
    `;

    municipio.disabled = true;

    if (!departamentoId) {

        municipio.innerHTML = `
            <option value="">
                Seleccione primero un departamento
            </option>
        `;

        return;

    }

    try {

        const respuesta = await fetch(
            `ajax/municipios.php?departamento_id=${departamentoId}`
        );

        const municipios = await respuesta.json();

        municipio.innerHTML = `
            <option value="">
                Seleccione una ciudad / municipio
            </option>
        `;

        municipios.forEach(municipioData => {

            municipio.innerHTML += `
                <option value="${municipioData.id}">
                    ${municipioData.nombre}
                </option>
            `;

        });

        municipio.disabled = false;

    } catch (error) {

        console.error(error);

        municipio.innerHTML = `
            <option value="">
                Error cargando municipios
            </option>
        `;

    }

});

municipio.addEventListener("change", async () => {

    const municipioId = municipio.value;

    const valorEnvio = document.getElementById("valorEnvio");
    const totalPagar = document.getElementById("totalPagar");

    if (!municipioId) {

        return;

    }

    valorEnvio.innerHTML = "Calculando...";

    try {

        const respuesta = await fetch(
            `ajax/tarifa_envio.php?municipio_id=${municipioId}`
        );

        const json = await respuesta.json();

        if (!json.ok) {

            throw new Error(json.mensaje);

        }

        const precioEnvio = Number(json.precio);

        valorEnvio.innerHTML =
            "$" + precioEnvio.toLocaleString("es-CO");

        const subtotalTexto =
            document
                .querySelector("#totalPagar")
                .dataset.subtotal;

        const subtotal = Number(subtotalTexto);

        const total = subtotal + precioEnvio;

        totalPagar.style.opacity = "0.4";

        setTimeout(() => {

            totalPagar.innerHTML =
                "$" + total.toLocaleString("es-CO");

            totalPagar.style.opacity = "1";

        }, 150);

    } catch (error) {

        console.error(error);

        valorEnvio.innerHTML = "Error";

        alert(error.message);

    }

});