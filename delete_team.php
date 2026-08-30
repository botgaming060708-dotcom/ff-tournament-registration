<?php

header("Content-Type: application/json");

include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["id"])) {

        $id = intval($_POST["id"]);

        $sql = "DELETE FROM teams WHERE id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {

            echo json_encode([
                "success" => true,
                "message" => "Team deleted successfully"
            ]);

        } else {

            echo json_encode([
                "success" => false,
                "message" => "Delete failed"
            ]);
        }

        $stmt->close();

    } else {

        echo json_encode([
            "success" => false,
            "message" => "ID missing"
        ]);
    }

} else {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request"
    ]);
}

$conn->close();

?>