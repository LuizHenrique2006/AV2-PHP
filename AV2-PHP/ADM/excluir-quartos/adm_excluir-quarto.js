
document.getElementById("formExcluir").addEventListener("submit", function(event) {

    event.preventDefault();

    let id = document.getElementById("id").value;

    if (confirm("Deseja realmente excluir este quarto?")) {

        fetch("../php/excluir-quarto.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                id: id
            })
        })
        .then(resposta => resposta.json())
        .then(dados => {

            document.getElementById("mensagem").innerHTML = dados.mensagem;

        });

    }

});
