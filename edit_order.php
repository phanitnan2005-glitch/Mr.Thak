
<?php
require_once "db.php";

$customer_id = $_GET["customer_id"] ?? "";
$product_id = $_GET["product_id"] ?? "";
$order_data = $_GET["order_data"] ?? "";
$order_pice = $_GET["order_pice"] ?? "";

$sql = "SELECT * FROM order_tbl
        WHERE customer_id = ?
        AND product_id = ?
        AND order_data = ?
        AND order_pice = ?
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->execute([$customer_id, $product_id, $order_data, $order_pice]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("ไม่พบข้อมูลคำสั่งซื้อ");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_date = $_POST["order_data"];
    $new_quantity = $_POST["order_pice"];

    $sql = "UPDATE order_tbl
            SET order_data = ?, order_pice = ?
            WHERE customer_id = ?
            AND product_id = ?
            AND order_data = ?
            AND order_pice = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $new_date,
        $new_quantity,
        $customer_id,
        $product_id,
        $order_data,
        $order_pice
    ]);

    header("Location: order.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขคำสั่งซื้อ</title>
<style>
body {font-family:Arial;background:#f1f2f4;padding:30px;color:#333;}
.container {background:white;max-width:500px;margin:auto;padding:25px;border-radius:10px;}
input {width:100%;padding:12px;margin:8px 0 15px;box-sizing:border-box;}
button {background:#30343b;color:white;padding:12px 20px;border:0;border-radius:6px;cursor:pointer;}
a {color:#555;margin-left:10px;}
</style>
</head>
<body>
<div class="container">
<h2>แก้ไขข้อมูลคำสั่งซื้อ</h2>

<form method="POST">

<label>รหัสลูกค้า</label>
<input type="text" value="<?= htmlspecialchars($order['customer_id']) ?>" disabled>

<label>รหัสสินค้า</label>
<input type="text" value="<?= htmlspecialchars($order['product_id']) ?>" disabled>

<label>วันที่สั่งซื้อ</label>
<input type="datetime-local" name="order_data"
value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($order['order_data']))) ?>" required>

<label>จำนวนที่สั่งซื้อ</label>
<input type="number" name="order_pice" min="1"
value="<?= htmlspecialchars($order['order_pice']) ?>" required>

<button type="submit">บันทึกการแก้ไข</button>
<a href="order.php">กลับ</a>

</form>
</div>
</body>
</html>
