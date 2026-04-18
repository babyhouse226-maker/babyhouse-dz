<?php
require "db.php";
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$cat    = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$search = isset($_GET['search'])   ? mysqli_real_escape_string($conn, $_GET['search'])   : '';

$sql = "SELECT * FROM products WHERE 1=1";
if ($cat && $cat !== 'all') $sql .= " AND category = '$cat'";
if ($search)                $sql .= " AND (name LIKE '%$search%' OR category LIKE '%$search%')";

$result = mysqli_query($conn, $sql);
$data   = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>