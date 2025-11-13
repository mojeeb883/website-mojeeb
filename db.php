<?php
// اتصال به دیتابیس
$conn = new mysqli("localhost", "root", "", "mojeeb_db");

// بررسی اتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


require_once __DIR__ . '/db.php'; // مسیر درست به فایل db.php

?>