document
    .getElementById("formRegistro")
    .addEventListener("submit", registrar);

async function registrar(e) {

    e.preventDefault();

    const datos = new FormData(e.target);

    const respuesta = await fetch("ajax/registro.php", {

        method: "POST",

        body: datos

    });

    const json = await respuesta.json();

    document.getElementById("toastMensaje").innerHTML =
        json.mensaje;

    new bootstrap.Toast(

        document.getElementById("toastCarrito")

    ).show();

    if (json.ok) {

        setTimeout(() => {

            location.href = "login.php";

        }, 1500);

    }

}