
<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $customer_id = $_POST["customer_id"] ?? "";
    $product_id = $_POST["product_id"] ?? "";
    $order_data = $_POST["order_data"] ?? "";
    $order_pice = $_POST["order_pice"] ?? "";

    $sql = "DELETE FROM order_tbl
            WHERE customer_id = ?
            AND product_id = ?
            AND order_data = ?
            AND order_pice = ?
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $customer_id,
        $product_id,
        $order_data,
        $order_pice
    ]);
}

header("Location: order.php");
exit;
?>
