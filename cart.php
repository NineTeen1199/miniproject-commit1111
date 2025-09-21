<?php
session_start();
include 'db_connect.php';

// เพิ่มสินค้าลงตะกร้า
if(isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;
    header("Location: cart.php");
    exit;
}

// เพิ่มจำนวนสินค้า (+)
if(isset($_GET['increase'])) {
    $product_id = (int)$_GET['increase'];
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;
    header("Location: cart.php");
    exit;
}

// ลดจำนวนสินค้า (-)
if(isset($_GET['decrease'])) {
    $product_id = (int)$_GET['decrease'];
    if(isset($_SESSION['cart'][$product_id]) && $_SESSION['cart'][$product_id] > 1){
        $_SESSION['cart'][$product_id]--;
    }
    header("Location: cart.php");
    exit;
}

// ลบสินค้า
if(isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}

// แสดงสินค้าในตะกร้า
$cart_items = [];
$total = 0;

if(!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE product_id IN ($ids)");

    while($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['product_id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>
<link rel="stylesheet" href="cart.css">


<div class="topbar">
    <a class="back" href="product.html">
      <svg class="arrow" viewBox="0 0 24 24" width="36" height="36" aria-hidden="true">
        <path d="M15 18l-6-6 6-6" fill="none" stroke="#000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span class="back-text">กลับหน้าแรก</span>
    </a>
  </div>

<h2>ตะกร้าสินค้า</h2>
<?php if(empty($cart_items)) { echo "<p>ตะกร้าว่าง</p>"; } else { ?>
<table border="1">
    <tr>
        <th>สินค้า</th>
        <th>ราคา</th>
        <th>จำนวน</th>
        <th>รวม</th>
        <th>แก้ไข</th>
    </tr>
    <?php foreach($cart_items as $item): ?>
    <tr>
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td><?= number_format($item['price'],2) ?></td>
        <td>
            <a href="cart.php?decrease=<?= $item['product_id'] ?>">-</a>
            <?= $item['quantity'] ?>
            <a href="cart.php?increase=<?= $item['product_id'] ?>">+</a>
        </td>
        <td><?= number_format($item['subtotal'],2) ?></td>
        <td><a href="cart.php?remove=<?= $item['product_id'] ?>">ลบทั้งหมด</a></td>
    </tr>
    
    <?php endforeach; ?>
</table>

<p>รวมทั้งหมด: <?= number_format($total,2) ?> บาท</p>
<div class="button-group">
<a href="checkout.php" class="checkout-btn" >ไปหน้าชำระเงิน</a>
<a href="index.html" class="back-btn">ดูสินค้าอื่น</a>
</div>
<?php } ?>
 
