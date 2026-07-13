/* edroh :) */

/* Validaciones simples para los formularios del sistema */

document.addEventListener("DOMContentLoaded", function () {
    /* Se buscan todos los formularios que tenga la página */
    const formularios = document.querySelectorAll("form");

    /* Se recorre cada formulario encontrado */
    formularios.forEach(function (formulario) {
        formulario.addEventListener("submit", function (event) {
            /* Se buscan los campos obligatorios del formulario */
            const camposRequeridos = formulario.querySelectorAll("[required]");
            let formularioValido = true;

            /* Se revisa que los campos obligatorios no estén vacíos */
            camposRequeridos.forEach(function (campo) {
                if (campo.value.trim() === "") {
                    formularioValido = false;
                    campo.style.borderColor = "red";
                } else {
                    campo.style.borderColor = "#bbb";
                }
            });

            /* Se valida que el horómetro no tenga un valor negativo */
            const horometro = formulario.querySelector("input[name='horometro'], input[name='horometro_actual']");
            if (horometro && parseFloat(horometro.value) < 0) {
                formularioValido = false;
                horometro.style.borderColor = "red";
                alert("El horómetro no puede ser negativo.");
            }

            /* Si falta algún dato, se detiene el envío del formulario */
            if (!formularioValido) {
                event.preventDefault();
                alert("Debe completar todos los campos obligatorios.");
            }
        });
    });
});