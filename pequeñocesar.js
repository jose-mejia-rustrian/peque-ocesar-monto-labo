const formulario = document.getElementById("formulario");


    formulario.addEventListener("submit", function (event) {


        const nombre = document.getElementById("nombre").value.trim();
        const correo = document.getElementById("correo").value.trim();
        const clave = document.getElementById("contraseña").value.trim();



            event.preventDefault();

    });

