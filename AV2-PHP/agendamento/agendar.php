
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

$quarto = $dados["quarto"];
$entrada = $dados["entrada"];
$saida = $dados["saida"];

if ($entrada >= $saida || $entrada < date("Y-m-d")) {

    echo json_encode([
        "mensagem" => "Datas inválidas."
    ]);

    exit;
}

$sql = "SELECT * FROM quartos WHERE id = ? AND disponivel = 1";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $quarto);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {

    echo json_encode([
        "mensagem" => "Quarto não encontrado ou indisponível."
    ]);

    exit;
}

$sql = "SELECT * FROM reservas
        WHERE quarto_id = ?
        AND status != 'Cancelada'
        AND data_entrada < ?
        AND data_saida > ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("iss", $quarto, $saida, $entrada);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    echo json_encode([
        "mensagem" => "Quarto já reservado nesse período."
    ]);

} else {

    $usuario = $_SESSION["id"];

    $sql = "INSERT INTO reservas
            (usuario_id, quarto_id, data_entrada, data_saida, status)
            VALUES (?, ?, ?, ?, 'Pendente')";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("iiss", $usuario, $quarto, $entrada, $saida);

    if ($stmt->execute()) {

        echo json_encode([
            "mensagem" => "Reserva realizada com sucesso!"
        ]);

    } else {

        echo json_encode([
            "mensagem" => "Erro ao realizar reserva."
        ]);

    }

}

?>
