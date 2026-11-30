
<?php
require_once "db.php";

$sql = "SELECT * FROM order_tbl";
$stmt = $conn->query($sql);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ข้อมูลคำสั่งซื้อ</title>
<style>
body {font-family:Arial;background:#f1f2f4;margin:0;padding:30px;color:#333;}
.container {background:white;padding:25px;border-radius:10px;max-width:1100px;margin:auto;}
h1 {text-align:center;color:#30343b;}
table {width:100%;border-collapse:collapse;margin-top:20px;}
th,td {padding:12px;border:1px solid #ddd;text-align:center;}
th {background:#30343b;color:white;}
tr:nth-child(even) {background:#f1f2f4;}
a,button {display:inline-block;padding:9px 14px;text-decoration:none;border:0;border-radius:5px;margin:3px;cursor:pointer;font-size:14px;}
.back {background:#555;color:white;}
.add {background:#30343b;color:white;}
.edit {background:#64748b;color:white;}
.delete {background:#b91c1c;color:white;}
</style>
</head>
<body>
<div class="container">

<h1>ข้อมูลคำสั่งซื้อ</h1>

<a class="back" href="index.php">กลับหน้าหลัก</a>
<a class="add" href="add_order.php">+ เพิ่มคำสั่งซื้อ</a>

<table>
<tr>
<th>รหัสลูกค้า</th>
<th>รหัสสินค้า</th>
<th>วันที่สั่งซื้อ</th>
<th>จำนวนที่สั่งซื้อ</th>
<th>จัดการ</th>
</tr>

<?php foreach ($orders as $order): ?>
<tr>
<td><?= htmlspecialchars($order['customer_id']) ?></td>
<td><?= htmlspecialchars($order['product_id']) ?></td>
<td><?= htmlspecialchars($order['order_data']) ?></td>
<td><?= htmlspecialchars($order['order_pice']) ?></td>
<td>

<a class="edit" href="edit_order.php?customer_id=<?= urlencode($order['customer_id']) ?>&product_id=<?= urlencode($order['product_id']) ?>&order_data=<?= urlencode($order['order_data']) ?>&order_pice=<?= urlencode($order['order_pice']) ?>">แก้ไข</a>

<form method="POST" action="delete_order.php" style="display:inline;">
<input type="hidden" name="customer_id" value="<?= htmlspecialchars($order['customer_id']) ?>">
<input type="hidden" name="product_id" value="<?= htmlspecialchars($order['product_id']) ?>">
<input type="hidden" name="order_data" value="<?= htmlspecialchars($order['order_data']) ?>">
<input type="hidden" name="order_pice" value="<?= htmlspecialchars($order['order_pice']) ?>">
<button class="delete" type="submit">ลบ</button>
</form>

</td>
</tr>
<?php endforeach; ?>

</table>

<?php if (empty($orders)): ?>
<p>ยังไม่มีข้อมูลคำสั่งซื้อ</p>
<?php endif; ?>

</div>
</body>
</html>
