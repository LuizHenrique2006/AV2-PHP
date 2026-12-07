
const formBusca = document.getElementById('formBusca');
const resultados = document.getElementById('resultados');
const mensagem = document.getElementById('mensagem');

async function requisicao(dados) {
    const resposta = await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(dados)
    });
    return await resposta.json();
}

formBusca.addEventListener('submit', async function (evento) {
    evento.preventDefault();
    resultados.innerHTML = '';
    mensagem.textContent = 'Buscando...';

    const dados = await requisicao({
        acao: 'disponibilidade',
        data_inicio: document.getElementById('dataInicio').value,
        data_fim: document.getElementById('dataFim').value
    });

    if (dados.erro) {
        mensagem.textContent = dados.erro;
        return;
    }

    mensagem.textContent = dados.vagas.length ? 'Vagas disponíveis:' : 'Nenhuma vaga encontrada nesse período.';
    dados.vagas.forEach(function (vaga) {
        const card = document.createElement('div');
        card.className = 'vaga';
        card.innerHTML = `<h3>Quarto ${vaga.quarto} — Vaga ${vaga.vaga_id}</h3>
            <p>Banheiro: ${vaga.banheiro == 1 ? 'Sim' : 'Não'}</p>
            <p>${vaga.cama} / ${vaga.posicao}</p>
            <p>${vaga.perto_porta == 1 ? 'Perto da porta' : ''} ${vaga.perto_janela == 1 ? 'Perto da janela' : ''} ${vaga.sol_manha == 1 ? 'Sol da manhã' : ''}</p>
            <form class="formReserva">
                <label>Seu nome</label><input name="nome" required>
                <label>E-mail</label><input name="email" type="email" required>
                <button type="submit">Reservar esta vaga</button>
            </form>`;

        card.querySelector('.formReserva').addEventListener('submit', async function (evento) {
            evento.preventDefault();
            const form = evento.target;
            const retorno = await requisicao({
                acao: 'reservar',
                vaga_id: vaga.vaga_id,
                data_inicio: document.getElementById('dataInicio').value,
                data_fim: document.getElementById('dataFim').value,
                nome: form.nome.value,
                email: form.email.value
            });
            mensagem.textContent = retorno.sucesso || retorno.erro;
            if (retorno.reserva_id) mensagem.textContent += ' Número da reserva: ' + retorno.reserva_id;
        });
        resultados.appendChild(card);
    });
});

document.getElementById('formCancelar').addEventListener('submit', async function (evento) {
    evento.preventDefault();
    const retorno = await requisicao({
        acao: 'cancelar',
        reserva_id: document.getElementById('reservaId').value,
        email: document.getElementById('emailCancelamento').value
    });
    mensagem.textContent = retorno.sucesso || retorno.erro;
});
