
<?php
require_once "db.php";

$id = $_GET["id"] ?? "";
$message = "";

$stmt = $conn->prepare("SELECT * FROM customer_tbl WHERE customer_id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    die("ไม่พบข้อมูลลูกค้า");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["customer_name"]);
    $address = trim($_POST["customer_address"]);
    $phone = trim($_POST["customer_phone"]);

    $sql = "UPDATE customer_tbl
            SET customer_name = ?,
                customer_address = ?,
                customer_phone = ?
            WHERE customer_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $address, $phone, $id]);

    header("Location: customer.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขข้อมูลลูกค้า</title>
<style>
body {font-family:Arial;background:#f1f2f4;padding:30px;}
.container {background:white;max-width:500px;margin:auto;padding:25px;border-radius:10px;}
input {width:100%;padding:12px;margin:8px 0 15px;box-sizing:border-box;}
button {background:#30343b;color:white;padding:12px;border:0;border-radius:6px;cursor:pointer;}
a {margin-left:10px;color:#555;}
</style>
</head>
<body>
<div class="container">
<h2>แก้ไขข้อมูลลูกค้า</h2>

<form method="POST">
<label>รหัสลูกค้า</label>
<input type="text" value="<?= htmlspecialchars($customer['customer_id']) ?>" disabled>

<label>ชื่อลูกค้า</label>
<input type="text" name="customer_name" value="<?= htmlspecialchars($customer['customer_name']) ?>" required>

<label>ที่อยู่</label>
<input type="text" name="customer_address" value="<?= htmlspecialchars($customer['customer_address']) ?>" required>

<label>เบอร์โทรศัพท์</label>
<input type="text" name="customer_phone" value="<?= htmlspecialchars($customer['customer_phone']) ?>" required>

<button type="submit">บันทึกการแก้ไข</button>
<a href="customer.php">กลับ</a>
</form>

</div>
</body>
</html>
