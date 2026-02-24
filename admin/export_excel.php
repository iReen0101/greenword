<?php
include 'auth.php';
include '../db.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=contacts.xls");

echo "ชื่อ\tโทร\tEmail\tข้อความ\tวันที่\n";

$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    echo "{$row['fullname']}\t{$row['phone']}\t{$row['email']}\t{$row['message']}\t{$row['created_at']}\n";
}
exit;
