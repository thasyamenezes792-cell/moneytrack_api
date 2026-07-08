<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST");

include "config.php";

if (
    !isset($_POST['nama']) ||
    !isset($_POST['email']) ||
    !isset($_POST['password'])
) {
    echo json_encode([
        "success" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

$nama = trim($_POST['nama']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

$cek = $conn->query(
    "SELECT * FROM users WHERE email='$email'"
);

if ($cek->num_rows > 0) {

    echo json_encode([
        "success" => false,
        "message" => "Email sudah digunakan"
    ]);

} else {

    $sql = "INSERT INTO users(nama,email,password)
            VALUES('$nama','$email','$password')";

    if ($conn->query($sql)) {

        echo json_encode([
            "success" => true,
            "message" => "Registrasi berhasil"
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => $conn->error
        ]);
    }
}

$conn->close();

?>