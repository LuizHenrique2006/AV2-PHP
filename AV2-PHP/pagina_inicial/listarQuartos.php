
<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["tipo"]) || $_SESSION["tipo"] != "cliente") {
    http_response_code(401);
    echo json_encode([]);
    exit;
}

require "conexao.php";

$sql = "SELECT * FROM quartos WHERE disponivel = 1";

$resultado = $conexao->query($sql);

$quartos = [];

if ($resultado->num_rows > 0) {

    while ($linha = $resultado->fetch_assoc()) {

        $quartos[] = $linha;

    }

}

echo json_encode($quartos);

?>
