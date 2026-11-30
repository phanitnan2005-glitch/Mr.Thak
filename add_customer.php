
<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = trim($_POST["customer_id"]);
    $name = trim($_POST["customer_name"]);
    $address = trim($_POST["customer_address"]);
    $phone = trim($_POST["customer_phone"]);

    $sql = "INSERT INTO customer_tbl
            (customer_id, customer_name, customer_address, customer_phone)
            VALUES (?, ?, ?, ?)";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id, $name, $address, $phone]);

        $message = "เพิ่มข้อมูลลูกค้าสำเร็จ!";
    } catch (PDOException $e) {
        $message = "ไม่สามารถเพิ่มข้อมูลได้ กรุณาตรวจสอบรหัสลูกค้าว่าซ้ำหรือไม่";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มข้อมูลลูกค้านะครับ i sus</title>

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

<h2>เพิ่มข้อมูลลูกค้า</h2>

<?php if ($message != ""): ?>
<p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">

<label>รหัสลูกค้า</label>
<input type="text" name="customer_id" maxlength="4" required>

<label>ชื่อลูกค้า</label>
<input type="text" name="customer_name" maxlength="30" required>

<label>ที่อยู่</label>
<input type="text" name="customer_address" maxlength="50" required>

<label>เบอร์โทรศัพท์</label>
<input type="text" name="customer_phone" maxlength="10"
       pattern="[0-9]{10}" required>

<button type="submit">บันทึกข้อมูลลูกค้า</button>

</form>

<a href="customer.php">กลับหน้าข้อมูลลูกค้า</a>

</div>

</body>
</html>
