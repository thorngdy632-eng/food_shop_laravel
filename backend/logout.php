<?php
session_start(); // ចាប់ផ្ដើម Session
session_unset(); // លុបទិន្នន័យ Session ទាំងអស់
session_destroy(); // បំផ្លាញ Session ចោល

// បញ្ជូនអ្នកប្រើប្រាស់ទៅកាន់ទំព័រ auth.php (ឬ login page របស់អ្នក)
header("Location: ../register&login/auth.php");
exit();
?>