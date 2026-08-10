document
    .getElementById("formRecuperar")
    .addEventListener("submit", recuperarPassword);


async function recuperarPassword(e) {

    e.preventDefault();

    const formulario = e.target;

    const boton = document.getElementById("btnRecuperar");

    boton.disabled = true;

    boton.innerHTML = "Enviando...";


    try {

        const datos = new FormData(formulario);

        const respuesta = await fetch(
            "ajax/recuperar.php",
            {
                method: "POST",
                body: datos
            }
        );

        const json = await respuesta.json();


        if (!json.ok) {

            alert(json.mensaje);

            boton.disabled = false;

            boton.innerHTML = "Enviar enlace";

            return;
        }


        alert(json.mensaje);

        formulario.reset();

        boton.disabled = false;

        boton.innerHTML = "Enviar enlace";


    } catch (error) {

        console.error(error);

        alert(
            "Ocurrió un error al solicitar la recuperación."
        );

        boton.disabled = false;

        boton.innerHTML = "Enviar enlace";
    }

}