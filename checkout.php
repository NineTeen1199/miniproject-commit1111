<?php
session_start();
include 'db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $conn->query("INSERT INTO customers (fullname, email, phone) VALUES ('$fullname', '$email', '$phone')");
    $customer_id = $conn->insert_id;

    $conn->query("INSERT INTO orders (customer_id) VALUES ($customer_id)");
    $order_id = $conn->insert_id;

    foreach($_SESSION['cart'] as $product_id => $quantity) {
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity) VALUES ($order_id, $product_id, $quantity)");
    }

    unset($_SESSION['cart']);
    header("Location: receipt.php?order_id=$order_id");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ฟอร์มลูกค้า</title>
  <link rel="stylesheet" href="checkout.css">
  <!-- ใช้ icons จาก Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="topbar">
    <a class="back" href="index.html">
      <svg class="arrow" viewBox="0 0 24 24" width="36" height="36" aria-hidden="true">
        <path d="M15 18l-6-6 6-6" fill="none" stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="back-text">กลับหน้าแรก</span>
    </a>
  </div>

  <div class="form-container">
    <h2>ข้อมูลลูกค้า</h2>
    <form method="post">
      <div class="input-group">
        <input type="text" name="fullname" placeholder="ชื่อ - นามสกุล" required>
        <i class="fa fa-user"></i>
      </div>
      <div class="input-group">
        <input type="email" name="email" placeholder="Gmail" required>
        <i class="fa fa-envelope"></i>
      </div>
      <div class="input-group">
        <input type="text" name="phone" placeholder="เบอร์โทรศัพท์" required>
        <i class="fa fa-phone"></i>
      </div>
      <button type="submit" class="btn-submit">ยืนยันคำสั่งซื้อ</button>
    </form>
  </div>
</body>
</html>