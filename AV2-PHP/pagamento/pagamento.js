
document.getElementById("formPagamento").addEventListener("submit", function(event) {

    event.preventDefault();

    let reserva = document.getElementById("reserva").value;
    let valor = document.getElementById("valor").value;
    let metodo = document.getElementById("metodo").value;

    fetch("../php/pagamento.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            reserva: reserva,
            valor: valor,
            metodo: metodo
        })
    })
    .then(resposta => resposta.json())
    .then(dados => {

        document.getElementById("mensagem").innerHTML = dados.mensagem;

    });

});
