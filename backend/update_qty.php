<?php
session_start();
header('Content-Type: application/json');
include '../database/db_connect.php';

$input = json_decode(file_get_contents('php://input'), true);

if (isset($_SESSION['user_id']) && isset($input['food_id'])) {
    $u_id = $_SESSION['user_id'];
    $f_id = $input['food_id'];
    $delta = $input['delta']; // លេខ ១ ឬ -១

    if ($delta > 0) {
        $sql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $u_id AND product_id = $f_id";
    } else {
        $sql = "UPDATE cart SET quantity = quantity - 1 WHERE user_id = $u_id AND product_id = $f_id AND quantity > 1";
        // បើចង់ឱ្យលុបចោលពេល quantity = 0
        $conn->query("DELETE FROM cart WHERE user_id = $u_id AND product_id = $f_id AND quantity <= 0");
    }

    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>