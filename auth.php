<?php
session_start();
if (!isset($_SESSION['student_id'])) { header('Location: index.php'); exit; }
require_once '../includes/db.php';
$student = $conn->query("SELECT * FROM students WHERE id=".(int)$_SESSION['student_id'])->fetch_assoc();
?>
