<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'university_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#fff0f0;color:#c00;border:2px solid #c00;margin:40px;border-radius:8px;"><h2>Database Connection Failed</h2><p>' . $conn->connect_error . '</p><p>Please ensure XAMPP MySQL is running and the database is created.</p></div>');
}

$conn->set_charset("utf8mb4");

function getGrade($marks) {
    if ($marks >= 90) return 'A+';
    if ($marks >= 80) return 'A';
    if ($marks >= 70) return 'B';
    if ($marks >= 60) return 'C';
    if ($marks >= 50) return 'D';
    return 'F';
}

function sanitize($conn, $val) {
    return $conn->real_escape_string(trim($val));
}
?>
