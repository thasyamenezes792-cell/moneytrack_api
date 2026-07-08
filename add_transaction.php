<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "config.php";

$user_id = $_POST['user_id'];
$title = $_POST['title'];
$category = $_POST['category'];
$amount = $_POST['amount'];
$type = $_POST['type'];
$transaction_date = $_POST['transaction_date'];

$sql = "INSERT INTO transactions
(user_id,title,category,amount,type,transaction_date)
VALUES
('$user_id','$title','$category','$amount','$type','$transaction_date')";

if($conn->query($sql)){
    echo json_encode([
        "success"=>true
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "message"=>$conn->error
    ]);
}
?>