<?php
session_start();
require_once("../../API/dao/products.php");
require_once("../../API/dao/categories.php");
require_once("../../API/dao/orderItem.php");

if ($_SESSION['current_session'] == null){
  $_SESSION['fail_msg'] = "There is no open create session";
  header("Location:./");
}


$productDAO = new products();
$categoryDao = new Category();
$orderItemDao = new OrderItem();

$products = $productDAO->selectAllProducts();
$categories = $categoryDao->getAllCategories();

$success = "";

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = intval($_POST['quantity']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Remove item
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
}

// Submit order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    // $customer_name = $_POST['customer_name'];
    // $phone = $_POST['phone'];


    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $orderItemDAO->addOrderItem($order_id, $product_id, $qty);
    }

    unset($_SESSION['cart']);
    $success = "Order submitted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="../../ASSETS/CSS/add-order.css" />
  <title>Add Order</title>
</head>
<body>
  <div class="container">
    <h1>Add New Order</h1>
    <button type="button" class="btn btn-secondary" onclick="window.location.href='manage-orders.php'" style="margin-left: 10px;">Back</button>
    <?php if (!empty($success)): ?>
      <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <!-- <form method="post" class="order-form">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        <div>
          <label>Customer Name:</label>
          <input type="text" name="customer_name" required>
        </div>
        <div>
          <label>Phone:</label>
          <input type="text" name="phone" required>
        </div>
      </div>
      <button type="submit" name="add_to_cart">Continue Shopping</button>
    </form> -->

    <h2>Available Products</h2>
    <div class="products-grid">
      <?php foreach ($products as $product): ?>
        <div class="product-card">
          <div class="product-image">
            <img src="../../ASSETS/IMAGES/PRODUCTS/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
          </div>
          <div class="product-info">
            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
            <form method="post" class="add-to-cart-form">
              <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
              <input type="number" name="quantity" value="1" min="1" required>
              <button type="submit" name="add_to_cart" class="add-to-cart-btn">Add to Cart</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="cart-container">
      <h2>Order Summary</h2>
      <?php if (!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
          <thead>
            <tr>
              <th>Product</th>
              <th>Unit Price</th>
              <th>Qty</th>
              <th>Subtotal</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $pid => $qty):
              foreach ($products as $p) {
                if ($p['id'] == $pid) {
                  $name = $p['name'];
                  $price = $p['price'];
                  $image = $p['image'];
                  $subtotal = $qty * $price;
                  $total += $subtotal;
                  break;
                }
              }
            ?>
              <tr>
                <td>
                  <div style="display: flex; align-items: center; gap: 1rem;">
                    <img src="../../ASSETS/IMAGES/PRODUCTS/<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($name) ?>" width="50" height="50" style="border-radius: 4px; object-fit: cover;">
                    <?= htmlspecialchars($name) ?>
                  </div>
                </td>
                <td>$<?= number_format($price, 2) ?></td>
                <td><?= $qty ?></td>
                <td>$<?= number_format($subtotal, 2) ?></td>
                <td><a href="?remove=<?= $pid ?>" class="remove-item">Remove</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div class="cart-total">
          <strong>Total: $<?= number_format($total, 2) ?></strong>
        </div>
        <form method="post">
          <button type="submit" name="submit_order">Submit Order</button>
        </form>
      <?php else: ?>
        <div class="empty-cart">
          <p>Your cart is empty. Please add products to continue.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>