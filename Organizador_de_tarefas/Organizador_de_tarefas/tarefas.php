
<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require "conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    http_response_code(401);
    echo json_encode(["erro" => "Você precisa fazer login"]);
    exit;
}

$usuario_id = $_SESSION["usuario_id"];
$metodo = $_SERVER["REQUEST_METHOD"];
$dados = json_decode(file_get_contents("php://input"), true) ?? [];

try {

    if ($metodo == "GET") {

        $sql = $pdo->prepare("SELECT * FROM tarefas WHERE usuario_id = ? ORDER BY criada_em DESC");
        $sql->execute([$usuario_id]);

        echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));

    } elseif ($metodo == "POST") {

        $titulo = trim($dados["titulo"] ?? "");

        if ($titulo == "") {
            http_response_code(400);
            echo json_encode(["erro" => "Digite o nome da tarefa"]);
            exit;
        }

        $sql = $pdo->prepare("
            INSERT INTO tarefas
            (titulo, descricao, prioridade, data_prazo, usuario_id)
            VALUES (?, ?, ?, ?, ?)
        ");

        $sql->execute([
            $titulo,
            $dados["descricao"] ?? "",
            $dados["prioridade"] ?? "Media",
            !empty($dados["data_prazo"]) ? $dados["data_prazo"] : null,
            $usuario_id
        ]);

        echo json_encode(["mensagem" => "Tarefa salva com sucesso"]);

    } elseif ($metodo == "PUT") {

        $sql = $pdo->prepare("UPDATE tarefas SET concluida = ? WHERE id = ? AND usuario_id = ?");
        $sql->execute([$dados["concluida"], $dados["id"], $usuario_id]);

        echo json_encode(["mensagem" => "Tarefa atualizada"]);

    } elseif ($metodo == "DELETE") {

        $sql = $pdo->prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
        $sql->execute([$dados["id"], $usuario_id]);

        echo json_encode(["mensagem" => "Tarefa excluída"]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["erro" => $e->getMessage()]);
}
?>
