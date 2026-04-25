<?php
require "config.php";

$id = $_POST['id'];

$data = json_decode(file_get_contents(DB_PATH), true);

$data = array_filter($data, function($item) use ($id) {
    return $item['id'] !== $id;
});

file_put_contents(DB_PATH, json_encode(array_values($data), JSON_PRETTY_PRINT));

echo json_encode(["msg" => "Removido"]);
?>