<?php
require "config.php";

header("Content-Type: application/json");
echo file_get_contents(DB_PATH);
?>