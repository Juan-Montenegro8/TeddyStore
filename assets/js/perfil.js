document
    .getElementById("formPerfil")
    .addEventListener("submit", guardarPerfil);

async function guardarPerfil(e) {

    e.preventDefault();

    const datos = new FormData(e.target);

    const respuesta = await fetch("ajax/perfil.php", {

        method: "POST",

        body: datos

    });

    const json = await respuesta.json();

    if (json.ok) {

        alert(json.mensaje);

    }

}