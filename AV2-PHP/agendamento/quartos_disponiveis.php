<?php
header("Content-Type: application/json");

require_once("../conexao.php");

$dados = json_decode(file_get_contents("php://input"), true);

$dataEntrada = $dados["dataEntrada"];
$dataSaida = $dados["dataSaida"];

if ($dataEntrada >= $dataSaida) {
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "A data de saída deve ser depois da entrada."
    ]);
    exit;
}

$sql = "SELECT 
            q.id,
            q.numero,
            q.camas,
            q.banheiro,
            q.camas - COALESCE(SUM(r.quantidade_camas), 0) AS camas_disponiveis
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

$stmt->bind_param("ss", $dataSaida, $dataEntrada);

$stmt->execute();

$resultado = $stmt->get_result();

$quartos = [];

while ($linha = $resultado->fetch_assoc()) {
    $quartos[] = $linha;
}

echo json_encode($quartos);
?>