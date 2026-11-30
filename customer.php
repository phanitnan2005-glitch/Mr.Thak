
<?php
require_once "db.php";

$sql = "SELECT * FROM customer_tbl";
$stmt = $conn->query($sql);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ข้อมูลลูกค้า</title>
<style>
body {font-family:Arial;background:#f1f2f4;margin:0;padding:30px;color:#333;}
.container {background:white;padding:25px;border-radius:10px;max-width:1100px;margin:auto;}
h1 {text-align:center;color:#30343b;}
table {width:100%;border-collapse:collapse;margin-top:20px;}
th,td {padding:12px;border:1px solid #ddd;text-align:center;}
th {background:#30343b;color:white;}
tr:nth-child(even) {background:#f1f2f4;}
a {display:inline-block;padding:9px 14px;text-decoration:none;border-radius:5px;margin:3px;}
.back {background:#555;color:white;}
.add {background:#30343b;color:white;}
.edit {background:#64748b;color:white;}
.delete {background:#b91c1c;color:white;}
</style>
</head>
<body>

<div class="container">

<h1>ข้อมูลลูกค้า</h1>

<a class="back" href="index.php">กลับหน้าหลัก</a>
<a class="add" href="add_customer.php">+ เพิ่มลูกค้า</a>

<table>
<tr>
<th>รหัสลูกค้า</th>
<th>ชื่อลูกค้า</th>
<th>ที่อยู่</th>
<th>เบอร์โทรศัพท์</th>
<th>จัดการ</th>
</tr>

<?php foreach ($customers as $customer): ?>
<tr>
<td><?= htmlspecialchars($customer['customer_id']) ?></td>
<td><?= htmlspecialchars($customer['customer_name']) ?></td>
<td><?= htmlspecialchars($customer['customer_address']) ?></td>
<td><?= htmlspecialchars($customer['customer_phone']) ?></td>
<td>
<a class="edit" href="edit_customer.php?id=<?= urlencode($customer['customer_id']) ?>">แก้ไข</a>
<a class="delete" href="delete_customer.php?id=<?= urlencode($customer['customer_id']) ?>">ลบ</a>
</td>
</tr>
<?php endforeach; ?>

</table>

<?php if (empty($customers)): ?>
<p>ยังไม่มีข้อมูลลูกค้า</p>
<?php endif; ?>

</div>
</body>
</html>
