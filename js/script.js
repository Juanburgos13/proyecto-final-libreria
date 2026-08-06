const buscador = document.getElementById("buscarLibro");

if (buscador) {

    buscador.addEventListener("keyup", function () {

        let texto = this.value.toLowerCase();

        let filas = document.querySelectorAll("tbody tr");

        filas.forEach(fila => {

            fila.style.display =
                fila.innerText.toLowerCase().includes(texto)
                    ? ""
                    : "none";

        });

    });

}