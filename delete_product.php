
<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["product_id"] ?? "";

    try {
        $stmt = $conn->prepare(
            "DELETE FROM product_tbl WHERE product_id = ?"
        );
        $stmt->execute([$id]);

        header("Location: product.php");
        exit;

    } catch (PDOException $e) {
        die("ไม่สามารถลบสินค้าได้ เพราะอาจมีคำสั่งซื้ออ้างอิงสินค้านี้อยู่");
    }
}

header("Location: product.php");
exit;
?>
