<?php

$conn = mysqli_connect("localhost", "root", "", "A_D_H");

if (!$conn) {
    die("Database connection failed");
}

$id = $_POST['id'];
$type = $_POST['type'];

if ($type == "like") {
    mysqli_query($conn, "UPDATE artworks SET likes = likes + 1 WHERE id = $id");
}

if ($type == "dislike") {
    mysqli_query($conn, "UPDATE artworks SET dislikes = dislikes + 1 WHERE id = $id");
}

// Get updated counts
$result = mysqli_query($conn, "SELECT likes, dislikes FROM artworks WHERE id = $id");
$row = mysqli_fetch_assoc($result);

echo json_encode([
    "status" => "success",
    "likes" => $row['likes'],
    "dislikes" => $row['dislikes']
]);

?>