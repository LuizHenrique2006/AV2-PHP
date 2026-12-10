

let quartosDisponiveis = [];

document.getElementById("buscarQuartos").addEventListener("click", buscarQuartos);

async function buscarQuartos() {

    let entrada = document.getElementById("entrada").value;
    let saida = document.getElementById("saida").value;

    let quarto = document.getElementById("quarto");
    let camas = document.getElementById("quantidadeCamas");
    let mensagem = document.getElementById("mensagem");

    quarto.innerHTML = "";
    camas.innerHTML = "";
    mensagem.innerHTML = "";

    if (entrada == "" || saida == "") {
        mensagem.innerHTML = "Informe as datas de entrada e saída.";
        return;
    }

    if (entrada >= saida) {
        mensagem.innerHTML = "A saída deve ser depois da entrada.";
        return;
    }

    try {

        let resposta = await fetch("../php/quartos_disponiveis.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                dataEntrada: entrada,
                dataSaida: saida
            })
        });

        quartosDisponiveis = await resposta.json();

        if (!Array.isArray(quartosDisponiveis)) {
            mensagem.innerHTML =
                quartosDisponiveis.mensagem || "Erro ao consultar quartos.";
            return;
        }

        if (quartosDisponiveis.length == 0) {
            quarto.innerHTML =
                "<option value=''>Nenhum quarto disponível</option>";

            mensagem.innerHTML =
                "Não existem camas disponíveis nessas datas.";

            return;
        }

        quarto.innerHTML = "<option value=''>Escolha um quarto</option>";

        quartosDisponiveis.forEach(function(item) {

            quarto.innerHTML += `
                <option value="${item.id}">
                    Quarto ${item.numero} -
                    ${item.camas_disponiveis} camas disponíveis
                </option>
            `;

        });

        mensagem.innerHTML = "Quartos disponíveis encontrados.";

    } catch (erro) {

        mensagem.innerHTML = "Erro ao consultar disponibilidade.";

    }
}


document.getElementById("quarto").addEventListener("change", function() {

    let idQuarto = this.value;
    let camas = document.getElementById("quantidadeCamas");

    camas.innerHTML = "";

    if (idQuarto == "") {
        camas.innerHTML = "<option value=''>Escolha um quarto</option>";
        return;
    }

    let quartoSelecionado = quartosDisponiveis.find(function(item) {
        return item.id == idQuarto;
    });

    if (!quartoSelecionado) {
        return;
    }

    let quantidadeDisponivel =
        parseInt(quartoSelecionado.camas_disponiveis);

    camas.innerHTML = "<option value=''>Escolha a quantidade</option>";

    for (let i = 1; i <= quantidadeDisponivel; i++) {
        camas.innerHTML += `<option value="${i}">${i} cama(s)</option>`;
    }

});


document.getElementById("formAgendamento").addEventListener("submit", async function(event) {

    event.preventDefault();

    let quarto = document.getElementById("quarto").value;
    let entrada = document.getElementById("entrada").value;
    let saida = document.getElementById("saida").value;
    let quantidadeCamas =
        document.getElementById("quantidadeCamas").value;

    let mensagem = document.getElementById("mensagem");

    if (quarto == "" || quantidadeCamas == "") {
        mensagem.innerHTML =
            "Escolha um quarto e a quantidade de camas.";
        return;
    }

    try {

        let resposta = await fetch("../php/agendar.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                quarto: quarto,
                entrada: entrada,
                saida: saida,
                quantidade_camas: quantidadeCamas
            })
        });

        let dados = await resposta.json();

        mensagem.innerHTML = dados.mensagem;

        if (dados.sucesso) {

            window.location.href =
                "pagamento.html?reserva=" + dados.reserva_id;

        }

    } catch (erro) {

        mensagem.innerHTML = "Erro ao realizar reserva.";

    }

});
