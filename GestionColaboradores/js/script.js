const modalAguinaldo = document.getElementById("modalAguinaldo");
const cerrarModalAguinaldo = document.getElementById("cerrarModalAguinaldo");

//Mostrar modal de aguinaldo automáticamente
if (typeof mostrarModalAguinaldo !== "undefined" && mostrarModalAguinaldo && modalAguinaldo) {
    modalAguinaldo.style.display = "block";
}

//Cerrar modal con la X
if (cerrarModalAguinaldo) {
    cerrarModalAguinaldo.addEventListener("click", function () {
        modalAguinaldo.style.display = "none";
    });
}

//Cerrar modal si se da clic fuera del contenido
window.addEventListener("click", function (e) {
    if (e.target === modalAguinaldo) {
        modalAguinaldo.style.display = "none";
    }
});