
<?php

header("Content-Type: application/json; charset=UTF-8");

$url = "https://bored-api.appbrewery.com/random";

$resposta = file_get_contents($url);

if ($resposta === false) {
    http_response_code(500);
    echo json_encode(["erro" => "Erro ao consultar API"]);
    exit;
}

echo $resposta;

?>


