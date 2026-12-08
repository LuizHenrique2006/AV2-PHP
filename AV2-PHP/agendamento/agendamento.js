
document.getElementById("formAgendamento").addEventListener("submit", function(event) {

    event.preventDefault();

    let quarto = document.getElementById("quarto").value;
    let entrada = document.getElementById("entrada").value;
    let saida = document.getElementById("saida").value;

    fetch("../php/agendar.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            quarto: quarto,
            entrada: entrada,
            saida: saida
        })
    })
    .then(resposta => resposta.json())
    .then(dados => {

        document.getElementById("mensagem").innerHTML = dados.mensagem;

    });

});
