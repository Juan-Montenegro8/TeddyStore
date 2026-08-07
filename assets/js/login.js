document
    .getElementById("formLogin")
    .addEventListener("submit", login);

async function login(e) {

    e.preventDefault();

    const datos = new FormData(e.target);

    const respuesta = await fetch("ajax/login.php", {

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

            location.href = "index.php";

        }, 1200);

    }

}