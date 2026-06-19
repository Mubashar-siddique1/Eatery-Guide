<?php
session_start();
$fname = $_SESSION["fname"];
$lname = $_SESSION["lname"];
$uid = $_SESSION["uid"];
$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');


$cartQuery = mysqli_query($conn, "
    SELECT c.cart_id, c.product_id, c.quantity, c.amount, p.pname, p.price, p.pimage
    FROM cart c
    JOIN product p ON c.product_id = p.pid
    WHERE c.user_id = '$uid'
");

if (mysqli_num_rows($cartQuery) === 0) {
    echo "<script>alert('Your cart is empty!'); window.location='user dashboard.php';</script>";
    exit;
}

// 🛍️ Place order
if (isset($_POST['place_order'])) {
    $address =$_POST['address'];
    $payment = $_POST['payment'];
    // Calculate total
    $total = 0;
      while ($row = mysqli_fetch_assoc($cartQuery)) {
        $total += $row['price'] * $row['quantity'];
    }

    // Insert into orders
    $insertOrder = mysqli_query($conn, "
        INSERT INTO orders (user_id,  total_amount,  order_status, shipping_address, payment_method)
        VALUES ('$uid',  '$total', 'Pending', '$address', '$payment' )
    ");

    if ($insertOrder) {
        $order_id = mysqli_insert_id($conn);

        // Insert order items
        mysqli_data_seek($cartQuery, 0);
        while ($row = mysqli_fetch_assoc($cartQuery)) {
            $pid = $row['product_id'];
            $qty = $row['quantity'];
            $price = $row['price'];

            mysqli_query($conn, "
                INSERT INTO order_items (ordid, product_id, item_quantity, item_price)
                VALUES ('$order_id', '$pid', '$qty', '$price')
            ");
        }

        // Clear the user's cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id='$uid'");

        echo "<script>alert('Order placed successfully!'); window.location='user dashboard.php';</script>";
        exit;
    } else {
        echo "<script>alert('Something went wrong while placing your order.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .checkout-container { max-width: 950px; margin: 40px auto; }
    .card { border-radius: 12px; }
    .btn-gold { background-color: #d4af37; color: white; border-radius: 8px; }
    .btn-gold:hover { background-color: #c19e2b; color: #fff; }
  </style>
</head>
<body>

<div class="checkout-container">
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white text-center">
      <h4><i class="fas fa-shopping-bag"></i> Checkout</h4>
    </div>
    <div class="card-body">
      <div class="row">

        <!-- Cart Summary -->
        <div class="col-md-6 mb-4">
          <h5 class="fw-bold mb-3">Your Order</h5>
          <ul class="list-group">
            <?php 
            $grandTotal = 0;
            mysqli_data_seek($cartQuery, 0);
            while ($item = mysqli_fetch_assoc($cartQuery)):
              $subTotal = $item['price'] * $item['quantity'];
              $grandTotal += $subTotal;
            ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span>
                <img src="<?= $item['pimage'] ?>" width="50" height="50" class="rounded me-2">
                <?php echo $item['pname']; ?> (x<?= $item['quantity'] ?>)
              </span>
              <strong>$<?= number_format($subTotal, 2) ?></strong>
            </li>
            <?php endwhile; ?>
            <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
              <strong>Total</strong>
              <strong>$<?= number_format($grandTotal, 2) ?></strong>
            </li>
          </ul>
        </div>

        <!-- Billing Form -->
        <div class="col-md-6">
          <form method="POST">
            <h5 class="fw-bold mb-3">Shipping Details</h5>
         
            <div class="mb-3">
              <label class="form-label">Shipping Address</label>
              <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Payment Method</label>
              <select name="payment" class="form-select" required>
                <option value="Credit Card">Credit Card</option>
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="Bank Transfer">Bank Transfer</option>
              </select>
            </div>
            <button type="submit" name="place_order" class="btn btn-gold w-100">
              <i class="fas fa-lock"></i> Place Order Securely
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>


</body>
</html>
