
document.getElementById("formLogin").addEventListener("submit", function(event) {

    event.preventDefault();

    let email = document.getElementById("email").value;
    let senha = document.getElementById("senha").value;
    let tipo = document.getElementById("tipo").value;

    fetch("php/login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            email: email,
            senha: senha,
            tipo: tipo
        })
    })
    .then(resposta => resposta.json())
    .then(dados => {

        if (dados.sucesso) {
            window.location.href = dados.pagina;
        } else {
            document.getElementById("mensagem").innerHTML = dados.mensagem;
        }

    });

});
