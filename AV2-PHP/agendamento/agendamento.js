document.getElementById("dataEntrada").addEventListener("change", buscarQuartos);
document.getElementById("dataSaida").addEventListener("change", buscarQuartos);

async function buscarQuartos() {

    let dataEntrada = document.getElementById("dataEntrada").value;
    let dataSaida = document.getElementById("dataSaida").value;

    if (dataEntrada == "" || dataSaida == "") {
        return;
    }

    let resposta = await fetch("../php/quartos_disponiveis.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            dataEntrada: dataEntrada,
            dataSaida: dataSaida
        })
    });

    let quartos = await resposta.json();

    let lista = document.getElementById("quarto");

    lista.innerHTML = "";

    if (quartos.length == 0) {
        lista.innerHTML = "<option value=''>Nenhum quarto disponível</option>";
        return;
    }

    lista.innerHTML = "<option value=''>Escolha um quarto</option>";

    quartos.forEach(function(quarto) {

        lista.innerHTML += `
            <option value="${quarto.id}" data-camas="${quarto.camas_disponiveis}">
                Quarto ${quarto.numero} - ${quarto.camas_disponiveis} camas disponíveis
            </option>
        `;

    });

    atualizarCamas();

}

function atualizarCamas() {

    let quarto = document.getElementById("quarto");
    let camas = document.getElementById("quantidadeCamas");

    let opcao = quarto.options[quarto.selectedIndex];

    camas.innerHTML = "";

    if (!opcao || !opcao.dataset.camas) {
        camas.innerHTML = "<option value=''>Escolha primeiro um quarto</option>";
        return;
    }

    let quantidade = parseInt(opcao.dataset.camas);

    for (let i = 1; i <= quantidade; i++) {
        camas.innerHTML += `<option value="${i}">${i} cama(s)</option>`;
    }
}

document.getElementById("quarto").addEventListener("change", atualizarCamas);