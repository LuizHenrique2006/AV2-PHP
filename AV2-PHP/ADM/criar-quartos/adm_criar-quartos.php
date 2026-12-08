
<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["tipo"]) || $_SESSION["tipo"] != "admin") {

    http_response_code(401);

    echo json_encode([
        "mensagem" => "Acesso negado."
    ]);

    exit;
}

require "conexao.php";

$dados = json_decode(file_get_contents("php://input"), true);

$numero = $dados["numero"];
$camas = $dados["camas"];
$banheiro = $dados["banheiro"];
$disponivel = $dados["disponivel"];

if ($numero <= 0 || $camas <= 0) {

    echo json_encode([
        "mensagem" => "Número e quantidade de camas inválidos."
    ]);

} else {

    $sql = "INSERT INTO quartos
            (numero, camas, banheiro, disponivel)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("iiii", $numero, $camas, $banheiro, $disponivel);

    if ($stmt->execute()) {

        echo json_encode([
            "mensagem" => "Quarto cadastrado com sucesso!"
        ]);

    } else {

        echo json_encode([
            "mensagem" => "Erro ao cadastrar quarto."
        ]);

    }

}

?>
