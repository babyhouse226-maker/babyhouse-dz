<?php
require "db.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data    = json_decode(file_get_contents("php://input"), true);
$name    = mysqli_real_escape_string($conn, trim($data['name']    ?? ''));
$email   = mysqli_real_escape_string($conn, trim($data['email']   ?? ''));
$message = mysqli_real_escape_string($conn, trim($data['message'] ?? ''));

if (!$name || !$email || !$message) {
    echo json_encode(["success" => false, "msg" => "Please fill all fields"]);
    exit;
}

$sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "msg" => "Failed to save message"]);
}
?>