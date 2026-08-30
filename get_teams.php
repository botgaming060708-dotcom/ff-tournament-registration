<?php

header("Content-Type: application/json");

include "config.php";

$sql = "SELECT * FROM teams ORDER BY id DESC";

$result = $conn->query($sql);

$teams = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $teams[] = $row;
    }
}

echo json_encode($teams);

$conn->close();

?>