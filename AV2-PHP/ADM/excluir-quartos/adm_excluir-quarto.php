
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

if ($id <= 0) {

    echo json_encode([
        "mensagem" => "ID inválido."
    ]);

} else {

    $sql = "DELETE FROM quartos WHERE id = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {

        echo json_encode([
            "mensagem" => "Quarto excluído com sucesso!"
        ]);

    } else {

        echo json_encode([
            "mensagem" => "Quarto não encontrado."
        ]);

    }

}

?>
