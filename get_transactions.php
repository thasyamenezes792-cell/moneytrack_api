<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

include "config.php";

$user_id = $_GET['user_id'];

$result = $conn->query("
SELECT * FROM transactions
WHERE user_id='$user_id'
ORDER BY id DESC
");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);