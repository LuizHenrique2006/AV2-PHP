
document.getElementById("formEditar").addEventListener("submit", function(event) {

    event.preventDefault();

    let id = document.getElementById("id").value;
    let numero = document.getElementById("numero").value;
    let camas = document.getElementById("camas").value;
    let banheiro = document.getElementById("banheiro").value;
    let disponivel = document.getElementById("disponivel").value;

    fetch("../php/editar-quarto.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id: id,
            numero: numero,
            camas: camas,
            banheiro: banheiro,
            disponivel: disponivel
        })
    })
    .then(resposta => resposta.json())
    .then(dados => {

        document.getElementById("mensagem").innerHTML = dados.mensagem;

    });

});
