<?php
$servername = "localhost";  // ถ้าใช้ XAMPP/MAMP ใช้ localhost
$username   = "root";       // ค่า default คือ root
$password   = "";           // ค่า default คือว่าง
$dbname     = "shop_db";

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


