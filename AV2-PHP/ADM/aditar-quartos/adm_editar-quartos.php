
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

$id = $dados["id"];
$numero = $dados["numero"];
$camas = $dados["camas"];
$banheiro = $dados["banheiro"];
$disponivel = $dados["disponivel"];

if ($id <= 0 || $numero <= 0 || $camas <= 0) {

    echo json_encode([
        "mensagem" => "Dados inválidos."
    ]);

} else {

    $sql = "UPDATE quartos
            SET numero = ?, camas = ?, banheiro = ?, disponivel = ?
            WHERE id = ?";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param("iiiii", $numero, $camas, $banheiro, $disponivel, $id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {

        echo json_encode([
            "mensagem" => "Quarto atualizado com sucesso!"
        ]);

    } else {

        echo json_encode([
            "mensagem" => "Quarto não encontrado ou nenhuma alteração realizada."
        ]);

    }

}

?>
