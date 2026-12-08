
fetch("../php/listar-quartos-adm.php", {
    method: "GET"
})
.then(resposta => resposta.json())
.then(quartos => {

    let lista = document.getElementById("listaQuartos");

    if (quartos.length == 0) {

        lista.innerHTML = "Nenhum quarto cadastrado.";

    } else {

        quartos.forEach(function(quarto) {

            lista.innerHTML += `
                <div>
                    <h3>Quarto ${quarto.numero}</h3>
                    <p>ID: ${quarto.id}</p>
                    <p>Camas: ${quarto.camas}</p>
                    <p>Banheiro: ${quarto.banheiro == 1 ? "Sim" : "Não"}</p>
                    <p>Disponível: ${quarto.disponivel == 1 ? "Sim" : "Não"}</p>
                    <hr>
                </div>
            `;

        });

    }

});
