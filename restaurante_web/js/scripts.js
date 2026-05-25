/* =========================
   INICIO DEL SISTEMA
========================= */

console.log("Sistema Restaurante C&D iniciado");


/* =========================
   MENSAJE DE BIENVENIDA
========================= */

window.addEventListener("load", () => {

    console.log("Página cargada correctamente");

});


/* =========================
   EFECTO BOTÓN LOGIN
========================= */

const botonLogin = document.querySelector(".btn-login");

if(botonLogin){

    botonLogin.addEventListener("mouseenter", () => {

        botonLogin.style.transform = "scale(1.05)";

    });

    botonLogin.addEventListener("mouseleave", () => {

        botonLogin.style.transform = "scale(1)";

    });

}