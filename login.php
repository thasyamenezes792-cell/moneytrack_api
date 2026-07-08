<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

include "config.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users
        WHERE email='$email'
        AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    echo json_encode([
        "success"=>true,
        "id"=>$user['id'],
        "nama"=>$user['nama'],
        "email"=>$user['email']
    ]);

}else{

    echo json_encode([
        "success"=>false,
        "message"=>"Login gagal"
    ]);

}

?>