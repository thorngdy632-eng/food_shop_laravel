<?php
session_start();
header('Content-Type: application/json');
include '../database/db_connect.php'; // ពិនិត្យផ្លូវនេះឱ្យត្រូវជាមួយ Folder របស់អ្នក

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]); 
    exit();
}

$u_id = $_SESSION['user_id'];

// JOIN ជាមួយ Table foods ដើម្បីយកឈ្មោះ តម្លៃ និងរូបភាពមកបង្ហាញ
$sql = "SELECT c.product_id AS id, c.quantity AS qty, p.name, p.price, p.image 
        FROM cart c 
        JOIN foods p ON c.product_id = p.id 
        WHERE c.user_id = $u_id";

$result = $conn->query($sql);
$data = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>