
<?php
require_once "db.php";

$sql = "SELECT * FROM product_tbl";
$stmt = $conn->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ข้อมูลสินค้า</title>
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

<h1>ข้อมูลสินค้า</h1>

<a class="back" href="index.php">กลับหน้าหลัก</a>
<a class="add" href="add_product.php">+ เพิ่มสินค้า</a>

<table>
<tr>
<th>รหัสสินค้า</th>
<th>ชื่อสินค้า</th>
<th>ราคาสินค้า</th>
<th>จำนวนสินค้า</th>
<th>จัดการ</th>
</tr>

<?php foreach ($products as $product): ?>
<tr>
<td><?= htmlspecialchars($product['product_id']) ?></td>
<td><?= htmlspecialchars($product['product_name']) ?></td>
<td><?= htmlspecialchars($product['product_price']) ?></td>
<td><?= htmlspecialchars($product['product_pice']) ?></td>
<td>
<a class="edit" href="edit_product.php?id=<?= urlencode($product['product_id']) ?>">แก้ไข</a>

<form method="POST" action="delete_product.php" style="display:inline;">
<input type="hidden" name="product_id" value="<?= htmlspecialchars($product['product_id']) ?>">
<button class="delete" type="submit">ลบ</button>
</form>
</td>
</tr>
<?php endforeach; ?>

</table>

<?php if (empty($products)): ?>
<p>ยังไม่มีข้อมูลสินค้า</p>
<?php endif; ?>

</div>
</body>
</html>
