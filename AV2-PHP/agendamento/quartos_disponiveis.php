
<?php

session_start();

header("Content-Type: application/json");

require_once("../conexao.php");

// Verifica se o cliente está logado
if (!isset($_SESSION["id"]) || $_SESSION["tipo"] != "cliente") {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Você precisa estar logado como cliente."
    ]);

    exit;
}

// Recebe as datas do JavaScript
$dados = json_decode(file_get_contents("php://input"), true);

$entrada = $dados["dataEntrada"] ?? "";
$saida = $dados["dataSaida"] ?? "";

// Verifica se as datas foram informadas
if ($entrada == "" || $saida == "") {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Informe as datas."
    ]);

    exit;
}

// Verifica se as datas são válidas
$dataEntrada = DateTime::createFromFormat("!Y-m-d", $entrada);
$dataSaida = DateTime::createFromFormat("!Y-m-d", $saida);

if (!$dataEntrada ||
    $dataEntrada->format("Y-m-d") != $entrada ||
    !$dataSaida ||
    $dataSaida->format("Y-m-d") != $saida) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Datas inválidas."
    ]);

    exit;
}

// Verifica a ordem das datas e se a entrada não está no passado
if ($entrada < date("Y-m-d") || $entrada >= $saida) {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Verifique as datas escolhidas."
    ]);

    exit;
}

// Consulta quartos e calcula camas disponíveis
$sql = "SELECT
            q.id,
            q.numero,
            q.camas,
            q.banheiro,
            q.camas - COALESCE(SUM(r.quantidade_camas), 0)
                AS camas_disponiveis
        FROM quartos q

        LEFT JOIN reservas r
            ON q.id = r.quarto_id
            AND r.status IN ('Pendente', 'Confirmada')
            AND r.data_entrada < ?
            AND r.data_saida > ?

        WHERE q.disponivel = TRUE

        GROUP BY q.id, q.numero, q.camas, q.banheiro

        HAVING camas_disponiveis > 0";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $saida, $entrada);

$stmt->execute();

$resultado = $stmt->get_result();

$quartos = [];

while ($linha = $resultado->fetch_assoc()) {

    $quartos[] = $linha;

}

// Retorna os quartos em JSON
echo json_encode($quartos);

?>
