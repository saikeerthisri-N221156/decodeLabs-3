<?php

include "db.php";

header("Content-Type: application/json");

$sql = "SELECT * FROM movies";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);

    echo json_encode([
        "error" => "Failed to load movies"
    ]);

    exit;
}

$movies = [];

while ($row = $result->fetch_assoc()) {
    $movies[] = $row;
}

echo json_encode($movies, JSON_PRETTY_PRINT);

$conn->close();

?>