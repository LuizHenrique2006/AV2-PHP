<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'albergue.php';

function responder($dados, $status = 200) {
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

$entrada = json_decode(file_get_contents('php://input'), true);
if (!is_array($entrada)) $entrada = [];
$acao = $entrada['acao'] ?? '';

try {
    if ($acao === 'disponibilidade') {
        $inicio = $entrada['data_inicio'] ?? '';
        $fim = $entrada['data_fim'] ?? '';
        if (!$inicio || !$fim || $fim <= $inicio) responder(['erro'=>'Informe datas válidas. A saída deve ser depois da entrada.'], 400);

        $sql = "SELECT v.id AS vaga_id, q.numero AS quarto, q.banheiro, v.cama, v.posicao,
                       v.perto_porta, v.perto_janela, v.sol_manha
                FROM vagas v
                JOIN quartos q ON q.id = v.quarto_id
                WHERE NOT EXISTS (
                    SELECT 1 FROM reservas r
                    WHERE r.vaga_id = v.id AND r.status <> 'Cancelada'
                    AND r.data_inicio < ? AND r.data_fim > ?
                )
                ORDER BY q.numero, v.id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fim, $inicio]);
        responder(['vagas'=>$stmt->fetchAll()]);
    }

    if ($acao === 'reservar') {
        $nome = trim($entrada['nome'] ?? '');
        $email = trim($entrada['email'] ?? '');
        $vagaId = (int)($entrada['vaga_id'] ?? 0);
        $inicio = $entrada['data_inicio'] ?? '';
        $fim = $entrada['data_fim'] ?? '';

        if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$vagaId || !$inicio || !$fim || $fim <= $inicio)
            responder(['erro'=>'Preencha nome, e-mail, vaga e período corretamente.'], 400);
        if ($inicio < date('Y-m-d')) responder(['erro'=>'A data de entrada não pode estar no passado.'], 400);

        // Transação e verificação de conflito antes de gravar.
        $pdo->beginTransaction();
        $verifica = $pdo->prepare("SELECT id FROM reservas WHERE vaga_id = ? AND status <> 'Cancelada' AND data_inicio < ? AND data_fim > ? FOR UPDATE");
        $verifica->execute([$vagaId, $fim, $inicio]);
        if ($verifica->fetch()) {
            $pdo->rollBack();
            responder(['erro'=>'Essa vaga não está mais disponível para o período escolhido. Atualize a busca.'], 409);
        }

        $sql = "INSERT INTO reservas (vaga_id, nome_cliente, email, data_inicio, data_fim, forma_pagamento, status)
                VALUES (?, ?, ?, ?, ?, 'Cartao de credito', 'Pendente')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$vagaId, $nome, $email, $inicio, $fim]);
        $id = $pdo->lastInsertId();
        $pdo->commit();
        responder(['sucesso'=>'Reserva registrada. Pagamento por cartão está pendente de integração com gateway.', 'reserva_id'=>$id]);
    }

    if ($acao === 'cancelar') {
        $id = (int)($entrada['reserva_id'] ?? 0);
        $email = trim($entrada['email'] ?? '');
        $stmt = $pdo->prepare("SELECT id, data_inicio, status FROM reservas WHERE id = ? AND email = ?");
        $stmt->execute([$id, $email]);
        $reserva = $stmt->fetch();
        if (!$reserva) responder(['erro'=>'Reserva não encontrada para esse e-mail.'], 404);
        if ($reserva['status'] === 'Cancelada') responder(['erro'=>'Essa reserva já está cancelada.'], 400);
        $limite = date('Y-m-d', strtotime($reserva['data_inicio'].' -3 days'));
        if (date('Y-m-d') > $limite) responder(['erro'=>'Cancelamento permitido somente até três dias antes da entrada (limite: '.$limite.').'], 400);
        $upd = $pdo->prepare("UPDATE reservas SET status = 'Cancelada' WHERE id = ?");
        $upd->execute([$id]);
        responder(['sucesso'=>'Reserva cancelada.']);
    }

    responder(['erro'=>'Ação inválida.'], 400);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    responder(['erro'=>'Erro interno ao processar. Verifique conexão e banco de dados.'], 500);
}

<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=minimismo_albergue;charset=utf8mb4",
    "root",
    ""
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
?>