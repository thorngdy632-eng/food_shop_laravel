<?php
session_start();
header('Content-Type: application/json');
include '../database/db_connect.php'; // កែផ្លូវឱ្យចូលទៅក្នុង Folder database

$input = json_decode(file_get_contents('php://input'), true);

if (isset($_SESSION['user_id']) && isset($input['food_id'])) {
    $u_id = $_SESSION['user_id'];
    $f_id = $input['food_id'];
    
    // ពិនិត្យមើលថាមានម្ហូបនេះក្នុងកន្ត្រកហើយឬនៅ
    $check = $conn->query("SELECT id FROM cart WHERE user_id = $u_id AND product_id = $f_id");
    
    if ($check->num_rows > 0) {
        $sql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $u_id AND product_id = $f_id";
    } else {
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($u_id, $f_id, 1)";
    }

    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'សូម Login ជាមុនសិន']);
}
?>