<?php
include 'userheader.php';


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Orders </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .order-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      margin-bottom: 25px;
      padding: 20px;
    }
    .order-header {
      border-bottom: 1px solid #ddd;
      margin-bottom: 15px;
      padding-bottom: 10px;
    }
    .status-pending { color: #ffc107; font-weight: 600; }
    .status-completed { color: #28a745; font-weight: 600; }
    .status-cancelled { color: #dc3545; font-weight: 600; }
    .btn-gold { background-color: #d4af37; color: #fff; border-radius: 8px; }
    .btn-gold:hover { background-color: #c19e2b; }
  </style>
</head>
<body>

<div class="container py-5">
  <h2 class="mb-4"><i class="fas fa-box"></i> Your Orders</h2>

  <?php
  //  Fetch user orders
  $orders = mysqli_query($conn, "
    SELECT * FROM orders
    WHERE user_id = '$uid'
    ORDER BY ordcreated_at DESC
  ");

  if (mysqli_num_rows($orders) > 0) {
      while ($order = mysqli_fetch_assoc($orders)) {
          $ordid = $order['ordid'];
          $statusClass = '';
          if ($order['order_status'] == 'Pending') $statusClass = 'status-pending';
          elseif ($order['order_status'] == 'Completed') $statusClass = 'status-completed';
          elseif ($order['order_status'] == 'Cancelled') $statusClass = 'status-cancelled';

          echo "
          <div class='order-card'>
            <div class='order-header d-flex justify-content-between align-items-center'>
              <div>
                <h5 class='mb-1'>Order #{$order['ordid']}</h5>
                <small class='text-muted'>Placed on " . date('d M Y', strtotime($order['ordcreated_at'])) . "</small>
              </div>
              <div class='{$statusClass}'>{$order['order_status']}</div>
            </div>

            <p><strong>Shipping:</strong> {$order['shipping_address']}<br>
            <strong>Payment:</strong> {$order['payment_method']}</p>

            <table class='table table-bordered text-center align-middle mt-3'>
              <thead class='table-light'>
                <tr>
                  <th>Image</th>
                  <th>Product</th>
                  <th>Category</th>
                  <th>Quantity</th>
                  <th>Price</th>
                  <th>Subtotal</th>
                </tr>
              </thead>
              <tbody>
          ";

          //  Fetch items for this order
          $items = mysqli_query($conn, "
            SELECT oi.item_quantity, oi.item_price, p.pname, p.pimage, p.category
            FROM order_items oi
            JOIN product p ON oi.product_id = p.pid
            WHERE oi.ordid = '$ordid'
          ");

          $order_total = 0;
          while ($item = mysqli_fetch_assoc($items)) {
              $subtotal = $item['item_quantity'] * $item['item_price'];
              $order_total += $subtotal;

              echo "
              <tr>
                <td><img src='{$item['pimage']}' width='60' height='60' class='rounded'></td>
                <td>{$item['pname']}</td>
                <td>{$item['category']}</td>
                <td>{$item['item_quantity']}</td>
                <td>\${$item['item_price']}</td>
                <td>\$" . number_format($subtotal, 2) . "</td>
              </tr>";
          }

          echo "
              </tbody>
            </table>
            <div class='text-end mt-2'>
              <h5>Total: <span class='text-success'>\$" . number_format($order['total_amount'], 2) . "</span></h5>
            </div>
          </div>
          ";
      }
  } else {
      echo "<div class='alert alert-secondary text-center'>You have not placed any orders yet.</div>";
  }
  ?>

  <div class="mt-4 text-end">
    <a href="user dashboard.php" class="btn btn-gold">Continue Shopping</a>
  </div>
</div>

<script src="https://kit.fontawesome.com/a2d9d6e64d.js" crossorigin="anonymous"></script>
</body>
</html>
