<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "config.php";

$id = $_POST['id'];
$title = $_POST['title'];
$amount = $_POST['amount'];

$sql = "UPDATE transactions
SET title='$title',
    amount='$amount'
WHERE id='$id'";

if($conn->query($sql)){
    echo json_encode([
        "success" => true
    ]);
}else{
    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
}
?>