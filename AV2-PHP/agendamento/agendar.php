<?php

session_start();

header("Content-Type: application/json");

require_once("../conexao.php");

// Verifica se o cliente está logado
if (!isset($_SESSION["id"]) || !isset($_SESSION["tipo"]) ||
    $_SESSION["tipo"] != "cliente") {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Você precisa estar logado como cliente."
    ]);

    exit;
}

// Recebe os dados do JavaScript
$dados = json_decode(file_get_contents("php://input"), true);

$usuario = (int)$_SESSION["id"];

$quarto = $dados["quarto"] ?? "";
$entrada = $dados["entrada"] ?? "";
$saida = $dados["saida"] ?? "";
$quantidadeCamas = $dados["quantidade_camas"] ?? "";

// Verifica campos
if ($quarto == "" || $entrada == "" ||
    $saida == "" || $quantidadeCamas == "") {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Preencha todos os campos."
    ]);

    exit;
}

// Verifica os valores numéricos
if (!ctype_digit((string)$quarto) ||
    !ctype_digit((string)$quantidadeCamas) ||
    (int)$quarto <= 0 ||
    (int)$quantidadeCamas <= 0) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Quarto ou quantidade de camas inválidos."
    ]);

    exit;
}

$quarto = (int)$quarto;
$quantidadeCamas = (int)$quantidadeCamas;

// Valida as datas
$dataEntrada = DateTime::createFromFormat("!Y-m-d", $entrada);
$dataSaida = DateTime::createFromFormat("!Y-m-d", $saida);

if (!$dataEntrada ||
    $dataEntrada->format("Y-m-d") != $entrada ||
    !$dataSaida ||
    $dataSaida->format("Y-m-d") != $saida) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Informe datas válidas."
    ]);

    exit;
}

if ($entrada < date("Y-m-d") || $entrada >= $saida) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Verifique as datas da reserva."
    ]);

    exit;
}

try {

    // Inicia a transação
    $conn->begin_transaction();

    // Busca e bloqueia o quarto durante a verificação
    $sql = "SELECT camas
            FROM quartos
            WHERE id = ? AND disponivel = TRUE
            FOR UPDATE";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $quarto);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $dadosQuarto = $resultado->fetch_assoc();

    if (!$dadosQuarto) {
        throw new Exception("Quarto indisponível.");
    }

    $capacidade = (int)$dadosQuarto["camas"];

    // Calcula camas ocupadas no período
    $sql = "SELECT COALESCE(SUM(quantidade_camas), 0) AS ocupadas
            FROM reservas
            WHERE quarto_id = ?
            AND data_entrada < ?
            AND data_saida > ?
            AND (
                status = 'Confirmada'
                OR (
                    status = 'Pendente'
                    AND criada_em >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)
                )
            )";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $quarto, $saida, $entrada);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $ocupacao = $resultado->fetch_assoc();

    $camasOcupadas = (int)$ocupacao["ocupadas"];

    $camasDisponiveis = $capacidade - $camasOcupadas;

    // Confere se ainda há camas suficientes
    if ($quantidadeCamas > $camasDisponiveis) {

        throw new Exception(
            "Não há camas suficientes. Disponíveis: " .
            max(0, $camasDisponiveis)
        );
    }

    // Cria a reserva
    $sql = "INSERT INTO reservas
            (usuario_id, quarto_id, data_entrada, data_saida,
             quantidade_camas, status)
            VALUES (?, ?, ?, ?, ?, 'Pendente')";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iissi",
        $usuario,
        $quarto,
        $entrada,
        $saida,
        $quantidadeCamas
    );

    $stmt->execute();

    // Guarda o ID da reserva recém-criada
    $idReserva = $stmt->insert_id;

    // Confirma a gravação
    $conn->commit();

    // Retorna sucesso e ID para o JavaScript
    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Reserva criada. Indo para pagamento...",
        "reserva_id" => $idReserva
    ]);

} catch (Exception $e) {

    // Desfaz se ocorreu algum erro
    $conn->rollback();

    echo json_encode([
        "sucesso" => false,
        "mensagem" => $e->getMessage()
    ]);

}

?>