<?php
date_default_timezone_set('America/Sao_Paulo');
$nomeArquivo = "consultas.json";

// pega o corpo da requisição (JSON enviado pelo JS)
$dadosRecebidos = file_get_contents("php://input");
$consulta = json_decode($dadosRecebidos, true);

if ($consulta && isset($consulta["cidade"])) {
    // se o arquivo já existir, carrega o conteúdo
    $consultas = [];
    if (file_exists($nomeArquivo)) {
        $consultas = json_decode(file_get_contents($nomeArquivo), true);
    }

    // adiciona a nova consulta
    $consultas[] = [
        "cidade" => $consulta["cidade"],
        "temperatura" => $consulta["temperatura"],
        "descricao" => $consulta["descricao"],
        "data" => date("d/m/Y H:i:s")
    ];

    // salva de volta no arquivo
    file_put_contents($nomeArquivo, json_encode($consultas, JSON_PRETTY_PRINT));

    echo json_encode(["status" => "ok"]);
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Dados inválidos"]);
}
?>
