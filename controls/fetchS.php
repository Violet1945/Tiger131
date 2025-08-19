<?php 
// รวมการเชื่อมต่อฐานข้อมูล 
include 'db.php';

// ดึงข้อมูลสินค้าจากตาราง products 

$sql = "SELECT `id`, `student_id`, `full_name`, `email`, `class`, `profile_image` FROM `students`"; 
$stmt = $pdo->prepare($sql);  // ใช้ PDO ในการเตรียมรับคำสั่ง SQL 
$stmt->execute();
?>