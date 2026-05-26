<?php
include_once 'db_config.php';

$conn = new mysqli($host, $user, $pass, $db);

// កំណត់ឱ្យគាំទ្រអក្សរខ្មែរ
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    // បើ Error វានឹងបោះជា JSON ដើម្បីកុំឱ្យ JavaScript លោត Error សញ្ញា <
    header('Content-Type: application/json');
    die(json_encode(['success' => false, 'message' => "Database connection failed"]));
}
?>