document
    .getElementById("formLogin")
    .addEventListener("submit", login);

async function login(e) {

    e.preventDefault();

    const formulario = e.target;

    const boton = formulario.querySelector("button");

    boton.disabled = true;

    boton.innerHTML = "Ingresando...";

    try {

        const datos = new FormData(formulario);

        const respuesta = await fetch(
            "ajax/login.php",
            {
                method: "POST",
                body: datos
            }
        );

        const json = await respuesta.json();

        document.getElementById("toastMensaje").innerText =
            json.mensaje;

        const toast = new bootstrap.Toast(
            document.getElementById("toastCarrito")
        );

        toast.show();

        if (!json.ok) {

            boton.disabled = false;

            boton.innerHTML = "Ingresar";

            return;
        }

        setTimeout(() => {

            window.location.href = "index.php";

        }, 1000);

    } catch (error) {

        console.error(error);

        document.getElementById("toastMensaje").innerText =
            "Ocurrió un error al iniciar sesión.";

        new bootstrap.Toast(
            document.getElementById("toastCarrito")
        ).show();

        boton.disabled = false;

        boton.innerHTML = "Ingresar";

    }

}

async function handleGoogleCredential(response) {

    try {

        const datos = new FormData();

        datos.append(
            "credential",
            response.credential
        );

        const respuesta = await fetch(
            "ajax/google_login.php",
            {
                method: "POST",
                body: datos
            }
        );

        const json = await respuesta.json();

        console.log(
            "Respuesta Google:",
            json
        );

        document.getElementById("toastMensaje").innerText =
            json.mensaje;

        new bootstrap.Toast(
            document.getElementById("toastCarrito")
        ).show();

        if (!json.ok) {

            return;

        }

        setTimeout(() => {

            window.location.href = "index.php";

        }, 1000);

    } catch (error) {

        console.error(
            "Error Google:",
            error
        );

        document.getElementById("toastMensaje").innerText =
            "Ocurrió un error al iniciar sesión con Google.";

        new bootstrap.Toast(
            document.getElementById("toastCarrito")
        ).show();

    }

}