<?php
include 'userheader.php';


if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $price = $_POST['price'];
    $quantity = 1;
    $amount = $price * $quantity;

    // Check if product already in cart
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$uid' AND product_id='$product_id'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1, amount = amount + '$price' WHERE user_id='$uid' AND product_id='$product_id'");
    } else {
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, amount) VALUES ('$uid', '$product_id', '$quantity', '$amount')");
    }

    echo "<script>alert('Product Added in CArt Successfuly.'); window.location='cart.php';</script>";
 
}

// Remove item
if (isset($_GET['remove'])) {
    $cart_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE cart_id='$cart_id' AND user_id='$uid'");
    echo "<script>alert('Product Removed.'); window.location='cart.php';</script>";
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .table thead { background-color: #f1f1f1; }
    .btn-gold { background-color: #d4af37; color: #fff; border-radius: 8px; }
    .btn-gold:hover { background-color: #c19e2b; }
  </style>
</head>
<body>

<div class="container py-5">
  <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h2>

  <table class="table table-bordered text-center align-middle">
    <thead>
      <tr>
        <th>Image</th>
        <th>Product</th>
        <th>Design</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $total = 0;
      $result = mysqli_query($conn, "
        SELECT c.cart_id, c.quantity, c.amount, p.pname, p.price, p.pimage, p.category
        FROM cart c 
        JOIN product p ON c.product_id = p.pid 
        WHERE c.user_id = '$uid'
      ");
      
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $subtotal = $row['price'] * $row['quantity'];
              $total += $subtotal;
              echo "
              <tr>
                <td><img src='{$row['pimage']}' width='60' height='60' class='rounded'></td>
                <td>{$row['pname']}</td>
                <td>{$row['category']}</td>
                <td>\${$row['price']}</td>
                <td>{$row['quantity']}</td>
                <td>\${$subtotal}</td>
                <td><a href='cart.php?remove={$row['cart_id']}' class='btn btn-sm btn-danger'>Remove</a></td>
              </tr>";
          }
      } else {
          echo "<tr><td colspan='6' class='text-center text-muted'>Your cart is empty.</td></tr>";
      }
      ?>
    </tbody>
  </table>

  <div class="d-flex justify-content-between align-items-center mt-4">
    <h4>Total: <span class="text-success">$<?= number_format($total, 2) ?></span></h4>
    <?php if ($total > 0): ?>
      <a href="checkout.php" class="btn btn-gold px-4">Proceed to Checkout</a>
    <?php endif; ?>
  </div>
</div>

<script src="https://kit.fontawesome.com/a2d9d6e64d.js" crossorigin="anonymous"></script>
</body>
</html>
