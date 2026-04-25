<?php
require "config.php";

$nome = $_POST['nome'];
$faccao = $_POST['faccao'];
$classe = $_POST['classe'];

$data = json_decode(file_get_contents(DB_PATH), true);

$new = [
    "id" => uniqid(),
    "nome" => $nome,
    "faccao" => $faccao,
    "classe" => $classe
];

$data[] = $new;

file_put_contents(DB_PATH, json_encode($data, JSON_PRETTY_PRINT));

echo json_encode(["msg" => "Salvo com sucesso"]);
?>