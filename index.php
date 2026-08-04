<?php
header("Content-Type: application/json;charset=utf-8");
header("Access-Control-Allow-Origin: *");

$resposta = [
    "mensagem" => "Homem-Aranha o melhor filme!",
    "status" => "OK",
    "nome" => "Peter Parker",
    "idade" => "21 anos",
    "cidade" => "Nova York",
    "Peter Parker" => "Não é porque a gente perdeu alguém, que a gente precisa continuar sozinho"
];

echo json_encode($resposta)
?>