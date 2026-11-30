
<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["product_id"];
    $name = $_POST["product_name"];
    $price = $_POST["product_price"];
    $quantity = $_POST["product_pice"];

    $sql = "INSERT INTO product_tbl
            (product_id, product_name, product_price, product_pice)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$id, $name, $price, $quantity]);

    $message = "เพิ่มข้อมูลสินค้าสำเร็จ!";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มสินค้า</title>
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
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    box-sizing: border-box;
}
button {
    background: #2563eb;
    color: white;
    padding: 12px;
    border: 0;
    border-radius: 6px;
    cursor: pointer;
}
a {
    display: inline-block;
    margin-top: 15px;
}
</style>
</head>
<body>

<div class="container">
<h2>เพิ่มข้อมูลสินค้า</h2>

<?php if ($message): ?>
<p style="color:green"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
<label>รหัสสินค้า</label>
<input type="text" name="product_id" maxlength="4" required>

<label>ชื่อสินค้า</label>
<input type="text" name="product_name" maxlength="30" required>

<label>ราคาสินค้า</label>
<input type="number" name="product_price" min="0" required>

<label>จำนวนสินค้า</label>
<input type="number" name="product_pice" min="0" required>

<button type="submit">บันทึกสินค้า</button>
</form>

<a href="product.php">กลับหน้าข้อมูลสินค้า</a>
</div>

</body>
</html>
