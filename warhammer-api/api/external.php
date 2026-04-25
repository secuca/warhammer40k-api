<?php
header("Content-Type: application/json");

// API externa
$url = "https://api.sampleapis.com/futurama/characters";

$response = file_get_contents($url);
$data = json_decode($response, true);

$result = [];

foreach ($data as $char) {
    $result[] = [
        "nome" => $char['name']['first'] ?? "Desconhecido",
        "facção" => "Imperium",
        "classe" => "Space Marine"
    ];
}

// retorna só 6
echo json_encode(array_slice($result, 0, 6));
?>