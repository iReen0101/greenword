<?php
include 'db.php';

// กันคนเปิดไฟล์ตรง ๆ
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// รับค่า + trim
$fullname = trim($_POST['fullname'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$message  = trim($_POST['message'] ?? '');

// กันข้อมูลว่าง
if ($fullname === '' || $phone === '' || $email === '' || $message === '') {
    header("Location: index.php");
    exit;
}

// Insert
$sql = "INSERT INTO contacts (fullname, phone, email, message)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $fullname, $phone, $email, $message);
$stmt->execute();

$stmt->close();
$conn->close();

// เด้งหน้า
header("Location: home.php");
exit;
