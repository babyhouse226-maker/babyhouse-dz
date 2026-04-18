<?php
require "db.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data   = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

// ===== تسجيل =====
if ($action === 'register') {
    $name  = mysqli_real_escape_string($conn, trim($data['name']  ?? ''));
    $email = mysqli_real_escape_string($conn, trim($data['email'] ?? ''));
    $pass  = $data['password'] ?? '';

    if (!$name || !$email || !$pass) {
        echo json_encode(["success" => false, "msg" => "Please fill all fields"]);
        exit;
    }
    if (strlen($pass) < 6) {
        echo json_encode(["success" => false, "msg" => "Password must be at least 6 characters"]);
        exit;
    }

    $hashed = password_hash($pass, PASSWORD_DEFAULT);
    $sql    = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed')";

    if (mysqli_query($conn, $sql)) {
        $id = mysqli_insert_id($conn);
        echo json_encode(["success" => true, "user" => ["id" => $id, "name" => $name, "email" => $email]]);
    } else {
        echo json_encode(["success" => false, "msg" => "Email already exists"]);
    }
}

// ===== دخول =====
elseif ($action === 'login') {
    $email = mysqli_real_escape_string($conn, trim($data['email'] ?? ''));
    $pass  = $data['password'] ?? '';

    $sql    = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $user   = mysqli_fetch_assoc($result);

    if ($user && password_verify($pass, $user['password'])) {
        echo json_encode(["success" => true, "user" => ["id" => $user['id'], "name" => $user['name'], "email" => $user['email']]]);
    } else {
        echo json_encode(["success" => false, "msg" => "Invalid email or password"]);
    }
}

else {
    echo json_encode(["success" => false, "msg" => "Unknown action"]);
}
?>