
<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["id"]) || $_SESSION["tipo"] != "cliente") {

    http_response_code(401);

    echo json_encode([
        "mensagem" => "Faça login como cliente."
    ]);

    exit;
}

require "conexao.php";

$dados = json_decode(file_get_contents("php://input"), true);

$reserva = $dados["reserva"];
$valor = $dados["valor"];
$metodo = $dados["metodo"];

if ($valor <= 0) {

    echo json_encode([
        "mensagem" => "Valor inválido."
    ]);

    exit;
}

$sql = "SELECT * FROM reservas
        WHERE id = ?
        AND usuario_id = ?
        AND status = 'Pendente'";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("ii", $reserva, $_SESSION["id"]);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {

    echo json_encode([
        "mensagem" => "Reserva não encontrada ou já paga."
    ]);

} else {

    $sql = "INSERT INTO pagamentos
            (reserva_id, valor, metodo, status)
            VALUES (?, ?, ?, 'Aprovado')";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ids", $reserva, $valor, $metodo);

    if ($stmt->execute()) {

        $sql = "UPDATE reservas SET status = 'Confirmada'
                WHERE id = ? AND usuario_id = ?";

        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("ii", $reserva, $_SESSION["id"]);
        $stmt->execute();

        echo json_encode([
            "mensagem" => "Pagamento registrado e reserva confirmada!"
        ]);

    } else {

        echo json_encode([
            "mensagem" => "Erro ao registrar pagamento."
        ]);

    }

}

?>
