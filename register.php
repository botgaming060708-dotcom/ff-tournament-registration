<?php

header("Content-Type: application/json");

include "config.php";


$data = json_decode(
    file_get_contents("php://input"),
    true
);


if (!$data) {

    echo json_encode([
        "success" => false,
        "message" => "Invalid data received"
    ]);

    exit;
}


$team_name = trim($data["team_name"] ?? "");
$leader_name = trim($data["leader_name"] ?? "");
$freefire_uid = trim($data["freefire_uid"] ?? "");
$phone = trim($data["phone"] ?? "");

$player2 = trim($data["player2"] ?? "");
$player3 = trim($data["player3"] ?? "");
$player4 = trim($data["player4"] ?? "");


if (
    empty($team_name) ||
    empty($leader_name) ||
    empty($freefire_uid) ||
    empty($phone)
) {

    echo json_encode([
        "success" => false,
        "message" => "Please fill all required fields"
    ]);

    exit;
}


$sql = "
INSERT INTO teams
(
    team_name,
    leader_name,
    freefire_uid,
    phone,
    player2,
    player3,
    player4
)
VALUES (?, ?, ?, ?, ?, ?, ?)
";


$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "sssssss",

    $team_name,
    $leader_name,
    $freefire_uid,
    $phone,
    $player2,
    $player3,
    $player4
);


if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "🎉 Team registered successfully!"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Registration failed!"
    ]);

}


$stmt->close();
$conn->close();

?>
