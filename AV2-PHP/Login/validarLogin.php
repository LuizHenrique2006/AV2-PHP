
<?php

$conexao = new mysqli("localhost", "root", "", "albergue");

if ($conexao->connect_error) {
    die("Erro na conexão com o banco");
}

$conexao->set_charset("utf8");

?>


<?php

session_start();

header("Content-Type: application/json");

require "conexao.php";

$dados = json_decode(file_get_contents("php://input"), true);

$email = $dados["email"];
$senha = $dados["senha"];
$tipo = $dados["tipo"];

if ($tipo != "cliente" && $tipo != "admin") {

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Tipo de usuário inválido"
    ]);

} else {

    $sql = "SELECT * FROM usuarios WHERE email = ? AND tipo = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ss", $email, $tipo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario["senha"])) {

            session_regenerate_id(true);

            $_SESSION["id"] = $usuario["id"];
            $_SESSION["nome"] = $usuario["nome"];
            $_SESSION["tipo"] = $usuario["tipo"];

            if ($tipo == "admin") {
                $pagina = "../administrador/inicio.html";
            } else {
                $pagina = "../cliente/inicio.html";
            }

            echo json_encode([
                "sucesso" => true,
                "pagina" => $pagina
            ]);

        } else {

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Senha incorreta"
            ]);

        }

    } else {

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Usuário não encontrado"
        ]);

    }

}

?>
