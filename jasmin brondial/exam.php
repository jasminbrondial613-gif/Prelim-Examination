<?php
$data = json_decode(file_get_contents("dataset.json"), true);
foreach ($data as $p)
if (strtolower($p["address"]["city"]) === "makati")
echo $p["first_name"]." ".$p["last_name"].PHP_EOL;