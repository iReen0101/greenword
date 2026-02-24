<?php
include 'auth.php';
include '../db.php';

$result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f8;
}
.container {
    max-width: 1100px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}
th {
    background: #111;
    color: #fff;
}
.top {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}
a.btn {
    padding: 10px 14px;
    background: #111;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
}
</style>
</head>

<body>
<div class="container">

<div class="top">
    <h2>📋 ข้อมูลผู้ติดต่อ</h2>
    <div>
        <a class="btn" href="export_excel.php">⬇ Export Excel</a>
        <a class="btn" href="logout.php">Logout</a>
    </div>
</div>

<table>
<tr>
    <th>ชื่อ</th>
    <th>โทร</th>
    <th>Email</th>
    <th>ข้อความ</th>
    <th>วันที่</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['fullname']) ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
