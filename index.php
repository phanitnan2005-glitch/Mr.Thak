
<?php
// เชื่อมต่อฐานข้อมูล และซ่อนข้อความ echo จาก db.php
ob_start();
require_once "db.php";
ob_end_clean();

// นับจำนวนข้อมูล
$customerCount = $conn->query("SELECT COUNT(*) FROM customer_tbl")->fetchColumn();
$productCount = $conn->query("SELECT COUNT(*) FROM product_tbl")->fetchColumn();
$orderCount = $conn->query("SELECT COUNT(*) FROM order_tbl")->fetchColumn();

// ดึงข้อมูลลูกค้า 5 รายการ
$customers = $conn->query("
    SELECT * FROM customer_tbl
    ORDER BY customer_id
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// ดึงข้อมูลสินค้า 5 รายการ
$products = $conn->query("
    SELECT * FROM product_tbl
    ORDER BY product_id
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// ดึงข้อมูลคำสั่งซื้อ 5 รายการ
$orders = $conn->query("
    SELECT * FROM order_tbl
    ORDER BY order_data DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Management System</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, Tahoma, sans-serif;
    background: #EAF1FB;
    color: #1E293B;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    min-height: 100vh;
    background: linear-gradient(180deg, #172554, #1E40AF);
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 30px 20px;
}

.logo {
    font-size: 21px;
    font-weight: bold;
    padding-bottom: 30px;
    border-bottom: 1px solid #49639B;
    letter-spacing: 1px;
}

.menu-title {
    color: #AFC5F4;
    font-size: 12px;
    margin-top: 35px;
    margin-bottom: 15px;
}

.sidebar a {
    display: block;
    color: #E2E8F0;
    text-decoration: none;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: 0.2s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #0D9488;
    color: white;
    transform: translateX(3px);
}

/* MAIN */
.main {
    margin-left: 250px;
    padding: 30px;
}

.topbar {
    background: white;
    padding: 22px 28px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 15px #1e40af12;
    border-top: 4px solid #2563EB;
}

.topbar h2 {
    margin: 0;
    color: #172554;
}

.subtitle {
    color: #64748B;
    margin-top: 8px;
}

/* WELCOME */
.welcome {
    background: linear-gradient(120deg, #1D4ED8, #0D9488);
    color: white;
    padding: 30px;
    border-radius: 12px;
    margin-top: 25px;
    box-shadow: 0 6px 18px #2563eb30;
}

.welcome h2 {
    margin-top: 0;
}

/* SUMMARY CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 25px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    border-left: 5px solid #2563EB;
    box-shadow: 0 4px 15px #1e40af10;
    transition: 0.2s;
}

.card:nth-child(2) {
    border-left-color: #0D9488;
}

.card:nth-child(3) {
    border-left-color: #F59E0B;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px #1e40af20;
}

.card p {
    color: #64748B;
    margin: 0;
}

.number {
    font-size: 34px;
    font-weight: bold;
    margin-top: 12px;
    color: #172554;
}

/* DATA SECTION */
.section {
    background: white;
    padding: 24px;
    border-radius: 12px;
    margin-top: 25px;
    box-shadow: 0 4px 15px #1e40af10;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.section-header h3 {
    margin: 0;
    color: #172554;
    font-size: 19px;
}

.view-all {
    background: #2563EB;
    color: white;
    padding: 10px 17px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    transition: 0.2s;
}

.view-all:hover {
    background: #0D9488;
}

/* TABLE */
.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    min-width: 500px;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #E2E8F0;
    text-align: center;
    font-size: 14px;
}

th {
    background: #1E40AF;
    color: white;
}

tr:nth-child(even) {
    background: #F8FAFC;
}

tr:hover {
    background: #E0F2FE;
}

.empty {
    text-align: center;
    color: #94A3B8;
    padding: 22px;
}

/* FOOTER */
footer {
    text-align: center;
    color: #64748B;
    margin-top: 35px;
    padding: 15px;
    font-size: 13px;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .cards {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 800px) {
    .sidebar {
        width: 100%;
        min-height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .topbar {
        gap: 15px;
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">ORDER SYSTEM</div>

    <div class="menu-title">เมนูหลัก</div>

    <a href="index.php" class="active">หน้าหลัก</a>
    <a href="customer.php">ข้อมูลลูกค้า</a>
    <a href="product.php">ข้อมูลสินค้า</a>
    <a href="order.php">ข้อมูลคำสั่งซื้อ</a>

    <div class="menu-title">ระบบจัดการตัวเอง</div>

    <a href="add_customer.php">+ เพิ่มลูกค้า</a>
    <a href="add_product.php">+ เพิ่มสินค้า</a>
    <a href="add_order.php">+ เพิ่มคำสั่งซื้อ</a>

</div>

<!-- MAIN CONTENT -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div>
            <h2>Dashboard</h2>
            <div class="subtitle">
                ระบบบริหารจัดการคำสั่งซื้อ
            </div>
        </div>

        <strong>ADMINISTRATOR</strong>
    </div>

    <!-- WELCOME -->
    <div class="welcome">
        <h2>ยินดีต้อนรับเข้าสู่ระบบ</h2>
        <p>ORDER MANAGEMENT SYSTEM</p>
        <p>ระบบจัดการข้อมูลลูกค้า สินค้า และคำสั่งซื้อ</p>
    </div>

    <!-- SUMMARY -->
    <div class="cards">

        <div class="card">
            <p>ข้อมูลลูกค้าทั้งหมด</p>
            <div class="number">
                <?= $customerCount ?>
            </div>
        </div>

        <div class="card">
            <p>ข้อมูลสินค้าทั้งหมด</p>
            <div class="number">
                <?= $productCount ?>
            </div>
        </div>

        <div class="card">
            <p>คำสั่งซื้อทั้งหมด</p>
            <div class="number">
                <?= $orderCount ?>
            </div>
        </div>

    </div>

    <!-- CUSTOMER TABLE -->
    <div class="section">

        <div class="section-header">
            <h3>ข้อมูลลูกค้า</h3>
            <a class="view-all" href="customer.php">
                ดูข้อมูลทั้งหมด
            </a>
        </div>

        <div class="table-container">
            <table>
                <tr>
                    <th>รหัสลูกค้า</th>
                    <th>ชื่อลูกค้า</th>
                    <th>ที่อยู่</th>
                    <th>เบอร์โทรศัพท์</th>
                </tr>

                <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= htmlspecialchars($customer['customer_id']) ?></td>
                    <td><?= htmlspecialchars($customer['customer_name']) ?></td>
                    <td><?= htmlspecialchars($customer['customer_address']) ?></td>
                    <td><?= htmlspecialchars($customer['customer_phone']) ?></td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="4" class="empty">
                        ยังไม่มีข้อมูลลูกค้า
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

    </div>

    <!-- PRODUCT TABLE -->
    <div class="section">

        <div class="section-header">
            <h3>ข้อมูลสินค้า</h3>
            <a class="view-all" href="product.php">
                ดูข้อมูลทั้งหมด
            </a>
        </div>

        <div class="table-container">
            <table>
                <tr>
                    <th>รหัสสินค้า</th>
                    <th>ชื่อสินค้า</th>
                    <th>ราคาสินค้า</th>
                    <th>จำนวนสินค้า</th>
                </tr>

                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['product_id']) ?></td>
                    <td><?= htmlspecialchars($product['product_name']) ?></td>
                    <td><?= number_format((float)$product['product_price'], 2) ?> บาท</td>
                    <td><?= htmlspecialchars($product['product_pice']) ?></td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="4" class="empty">
                        ยังไม่มีข้อมูลสินค้า
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

    </div>

    <!-- ORDER TABLE -->
    <div class="section">

        <div class="section-header">
            <h3>ข้อมูลคำสั่งซื้อ</h3>
            <a class="view-all" href="order.php">
                ดูข้อมูลทั้งหมด
            </a>
        </div>

        <div class="table-container">
            <table>
                <tr>
                    <th>รหัสลูกค้า</th>
                    <th>รหัสสินค้า</th>
                    <th>วันที่สั่งซื้อ</th>
                    <th>จำนวนที่สั่งซื้อ</th>
                </tr>

                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['customer_id']) ?></td>
                    <td><?= htmlspecialchars($order['product_id']) ?></td>
                    <td><?= htmlspecialchars($order['order_data']) ?></td>
                    <td><?= htmlspecialchars($order['order_pice']) ?></td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="4" class="empty">
                        ยังไม่มีข้อมูลคำสั่งซื้อ
                    </td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

    </div>

    <footer>
        Order Management System
        <br>
        ระบบบริหารจัดการคำสั่งซื้อ
    </footer>

</div>

</body>
</html>
