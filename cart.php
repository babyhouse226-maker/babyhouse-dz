<?php
require "db.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data   = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? $_GET['action'] ?? '';

// ===== جلب السلة =====
if ($action === 'get') {
    $user_id = (int)($_GET['user_id'] ?? 0);
    if (!$user_id) { echo json_encode([]); exit; }

    $sql = "SELECT c.id, c.qty, p.id as product_id, p.name, p.price, p.image
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = $user_id";

    $result = mysqli_query($conn, $sql);
    $items  = [];
    while ($row = mysqli_fetch_assoc($result)) $items[] = $row;
    echo json_encode($items);
    exit;
}

// ===== إضافة =====
if ($action === 'add') {
    $user_id    = (int)($data['user_id']    ?? 0);
    $product_id = (int)($data['product_id'] ?? 0);
    if (!$user_id || !$product_id) { echo json_encode(["success" => false, "msg" => "Missing data"]); exit; }

    // إذا موجود زد الكمية
    $check = mysqli_query($conn, "SELECT id, qty FROM cart WHERE user_id=$user_id AND product_id=$product_id");
    if ($row = mysqli_fetch_assoc($check)) {
        $newQty = $row['qty'] + 1;
        mysqli_query($conn, "UPDATE cart SET qty=$newQty WHERE id={$row['id']}");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, qty) VALUES ($user_id, $product_id, 1)");
    }
    echo json_encode(["success" => true]);
    exit;
}

// ===== تحديث الكمية =====
if ($action === 'update') {
    $user_id    = (int)($data['user_id']    ?? 0);
    $product_id = (int)($data['product_id'] ?? 0);
    $qty        = (int)($data['qty']        ?? 0);

    if ($qty <= 0) {
        mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id AND product_id=$product_id");
    } else {
        mysqli_query($conn, "UPDATE cart SET qty=$qty WHERE user_id=$user_id AND product_id=$product_id");
    }
    echo json_encode(["success" => true]);
    exit;
}

// ===== حذف =====
if ($action === 'remove') {
    $user_id    = (int)($data['user_id']    ?? 0);
    $product_id = (int)($data['product_id'] ?? 0);
    mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id AND product_id=$product_id");
    echo json_encode(["success" => true]);
    exit;
}

echo json_encode(["success" => false, "msg" => "Unknown action"]);
?>