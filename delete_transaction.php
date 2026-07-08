<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "config.php";

$id = $_POST['id'];

$sql = "DELETE FROM transactions WHERE id='$id'";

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