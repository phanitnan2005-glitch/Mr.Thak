
<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $customer_id = trim($_POST["customer_id"]);
    $product_id = trim($_POST["product_id"]);
    $order_data = $_POST["order_data"];
    $order_pice = $_POST["order_pice"];

    $sql = "INSERT INTO order_tbl
            (customer_id, product_id, order_data, order_pice)
            VALUES (?, ?, ?, ?)";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $customer_id,
            $product_id,
            $order_data,
            $order_pice
        ]);

        $message = "เพิ่มข้อมูลคำสั่งซื้อสำเร็จ!";

    } catch (PDOException $e) {
        $message = "บันทึกไม่สำเร็จ กรุณาตรวจสอบรหัสลูกค้าและรหัสสินค้า";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มข้อมูลคำสั่งซื้อ</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    padding: 30px;
}

.container {
    background: white;
    max-width: 500px;
    margin: auto;
    padding: 25px;
    border-radius: 12px;
}

h2 {
    text-align: center;
    color: #1e293b;
}

label {
    display: block;
    margin-top: 15px;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    box-sizing: border-box;
}

button {
    width: 100%;
    background: #2563eb;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 6px;
    margin-top: 20px;
    cursor: pointer;
}

a {
    display: inline-block;
    margin-top: 15px;
    color: #2563eb;
}
</style>
</head>

<body>

<div class="container">

<h2>เพิ่มข้อมูลคำสั่งซื้อ</h2>

<?php if ($message != ""): ?>
<p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">

<label>รหัสลูกค้า</label>
<input type="text" name="customer_id" maxlength="4" required>

<label>รหัสสินค้า</label>
<input type="text" name="product_id" maxlength="4" required>

<label>วันที่สั่งซื้อ</label>
<input type="datetime-local" name="order_data" required>

<label>จำนวนที่สั่งซื้อ</label>
<input type="number" name="order_pice" min="1" required>

<button type="submit">บันทึกคำสั่งซื้อ</button>

</form>

<a href="order.php">กลับหน้าข้อมูลคำสั่งซื้อ</a>

</div>

</body>
</html>
