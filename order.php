<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // บันทึกหรือตรวจสอบลูกค้า
    $check_customer = "SELECT customer_id FROM customers WHERE phone='$phone'";
    $result = $conn->query($check_customer);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $customer_id = $row['customer_id'];
    } else {
        $conn->query("INSERT INTO customers (fullname, phone) VALUES ('$fullname', '$phone')");
        $customer_id = $conn->insert_id;
    }

    // สร้างคำสั่งซื้อใหม่
    $conn->query("INSERT INTO orders (customer_id) VALUES ($customer_id)");
    $order_id = $conn->insert_id;

    // เพิ่มสินค้าลงใน order_items
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity) VALUES ($order_id, $product_id, $quantity)");

    echo "<h2>✅ สั่งซื้อเรียบร้อยแล้ว</h2>";
    echo "<p>ขอบคุณคุณ <b>$fullname</b> ที่สั่งซื้อ!</p>";
    echo "<a href='order_history.php?phone=$phone'>ดูประวัติการสั่งซื้อ</a><br>";
    echo "<a href='index.html'>กลับหน้าแรก</a>";
}
?>