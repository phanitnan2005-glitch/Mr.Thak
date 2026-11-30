
<?php
require_once "db.php";

$id = $_GET["id"] ?? "";

$stmt = $conn->prepare("SELECT * FROM product_tbl WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("ไม่พบข้อมูลสินค้า");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["product_name"]);
    $price = $_POST["product_price"];
    $quantity = $_POST["product_pice"];

    $sql = "UPDATE product_tbl
            SET product_name = ?,
                product_price = ?,
                product_pice = ?
            WHERE product_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $price, $quantity, $id]);

    header("Location: product.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขข้อมูลสินค้า</title>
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
<h2>แก้ไขข้อมูลสินค้า</h2>

<form method="POST">
<label>รหัสสินค้า</label>
<input type="text" value="<?= htmlspecialchars($product['product_id']) ?>" disabled>

<label>ชื่อสินค้า</label>
<input type="text" name="product_name" maxlength="30"
value="<?= htmlspecialchars($product['product_name']) ?>" required>

<label>ราคาสินค้า</label>
<input type="number" name="product_price" min="0"
value="<?= htmlspecialchars($product['product_price']) ?>" required>

<label>จำนวนสินค้า</label>
<input type="number" name="product_pice" min="0"
value="<?= htmlspecialchars($product['product_pice']) ?>" required>

<button type="submit">บันทึกการแก้ไข</button>
<a href="product.php">กลับ</a>
</form>
</div>
</body>
</html>
