<?php
require "db.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data = json_decode(file_get_contents("php://input"), true);

$user_id  = (int)($data['user_id']  ?? 0);
$name     = mysqli_real_escape_string($conn, $data['name']    ?? '');
$phone    = mysqli_real_escape_string($conn, $data['phone']   ?? '');
$address  = mysqli_real_escape_string($conn, $data['address'] ?? '');
$total    = (int)($data['total'] ?? 0);
$items    = $data['items'] ?? [];

if (!$user_id || !$name || !$phone || !$address || !$total || !$items) {
    echo json_encode(["success" => false, "msg" => "Missing data"]);
    exit;
}

// حفظ الطلب
$sql = "INSERT INTO orders (user_id, user_name, phone, address, total)
        VALUES ($user_id, '$name', '$phone', '$address', $total)";

if (!mysqli_query($conn, $sql)) {
    echo json_encode(["success" => false, "msg" => "Order failed"]);
    exit;
}

$order_id = mysqli_insert_id($conn);

// حفظ المنتجات
foreach ($items as $item) {
    $pid   = (int)$item['product_id'];
    $iname = mysqli_real_escape_string($conn, $item['name']);
    $price = (int)$item['price'];
    $qty   = (int)$item['qty'];
    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, name, price, qty)
                         VALUES ($order_id, $pid, '$iname', $price, $qty)");
}

// امسح السلة بعد الطلب
mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");

echo json_encode(["success" => true, "order_id" => $order_id]);
?>