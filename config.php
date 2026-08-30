<?php

$host = "sqlXXX.infinityfree.com";
$username = "if0_42781136";
$password = "Siva20080907";
$database = "if0_42781136_fftournament";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);


if ($conn->connect_error) {

    die(
        json_encode([
            "success" => false,
            "message" => "Database connection failed"
        ])
    );

}

$conn->set_charset("utf8mb4");

?>