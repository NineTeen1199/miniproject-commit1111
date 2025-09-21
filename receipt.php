<?php
include 'db_connect.php';

// รับ order_id จาก checkout.php
if(!isset($_GET['order_id'])) {
    die("ไม่พบคำสั่งซื้อ");
}

$order_id = $_GET['order_id'];

// ดึงข้อมูลคำสั่งซื้อ + ลูกค้า
$order_query = $conn->query("
    SELECT o.order_id, o.order_date, c.fullname, c.phone
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    WHERE o.order_id = $order_id
");

if($order_query->num_rows == 0) {
    die("ไม่พบคำสั่งซื้อ");
}

$order = $order_query->fetch_assoc();

// ดึงรายการสินค้าของคำสั่งซื้อนี้
$items_query = $conn->query("
    SELECT p.name, oi.quantity, p.price, (oi.quantity*p.price) AS subtotal
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = $order_id
");

// คำนวณรวมทั้งหมด
$total = 0;
$items = [];
while($row = $items_query->fetch_assoc()) {
    $items[] = $row;
    $total += $row['subtotal'];
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Order Success</title>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="receipt.css" />
</head>
<body>
  <header class="topbar">
    <a class="back" href="index.html">
      <svg class="arrow" viewBox="0 0 24 24" width="36" height="36" aria-hidden="true">
        <path d="M15 18l-6-6 6-6" fill="none" stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="back-text">กลับหน้าแรก</span>
    </a>
  </header>

  <main class="page">
    <div class="card">
      <div class="card-head">คำสั่งซื้อของคุณสำเร็จแล้ว</div>
      <div class="card-body">
        <p class="order-number">ORDER : <?= $order['order_id'] ?></p>

        <p class="name"><?= htmlspecialchars($order['fullname']) ?></p>
        <p class="phone"><?= htmlspecialchars($order['phone']) ?></p>

        <div class="divider"></div>

        <?php foreach($items as $item): ?>
          <p class="product-title">ชื่อสินค้า</p>
          <p class="product-name"><?= htmlspecialchars($item['name']) ?></p>
          <p class="qty">จำนวน <?= $item['quantity'] ?> ชิ้น</p>
          <p class="price">ราคา <?= number_format($item['subtotal'], 2) ?> บาท</p>
        <?php endforeach; ?>

        <div class="divider"></div>
        <p class="total">รวมทั้งหมด: <?= number_format($total, 2) ?> บาท</p>

        <p class="thanks">ขอบคุณที่ใช้บริการ</p>
      </div>
    </div>
  </main>
</body>
</html>