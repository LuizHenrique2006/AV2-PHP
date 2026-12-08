
fetch("../php/listar-quartos.php", {
    method: "GET"
})
.then(resposta => resposta.json())
.then(quartos => {

    let lista = document.getElementById("listaQuartos");

    if (quartos.length == 0) {

        lista.innerHTML = "Nenhum quarto disponível.";

    } else {

        quartos.forEach(function(quarto) {

            lista.innerHTML += `
                <div>
                    <h3>Quarto ${quarto.numero}</h3>
                    <p>Camas: ${quarto.camas}</p>
                    <p>Banheiro: ${quarto.banheiro == 1 ? "Sim" : "Não"}</p>
                    <a href="agendamento.html">Agendar</a>
                </div>
                <hr>
            `;

        });

    }

});
