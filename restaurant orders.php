<?php


include 'restaurant header.php';




// APPROVE ORDER
if (isset($_GET['approve'])) {
    $order_id = $_GET['approve'];
    mysqli_query($conn, "UPDATE orders SET order_status='Confirmed' WHERE ordid='$order_id'");
    echo "<script>alert(' Order approved successfully!'); window.location='restaurant orders.php';</script>";
}

// CANCEL ORDER
if (isset($_GET['cancel'])) {
    $order_id = $_GET['cancel'];
    mysqli_query($conn, "UPDATE orders SET order_status='Cancelled' WHERE ordid='$order_id'");
    echo "<script>alert(' Order cancelled!'); window.location='restaurant orders.php';</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; }
    .badge { font-size: 0.85rem; }
  </style>
</head>
<body>

<div class="container py-4">

  <!-- Orders Section -->
  <section id="orders" class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h5><i class="fa fa-receipt me-2"></i>Orders</h5>
    </div>

    <div class="card p-3 shadow-sm">
      <div class="table-responsive">
        <table class="table mb-0 table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Email</th>
              <th>Category</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT ord.*, us.*, pd.category
            FROM orders ord
            JOIN user us ON ord.user_id = us.uid
            JOIN order_items oi ON ord.ordid = oi.orditem_id
            JOIN product pd ON oi.product_id = pd.pid
            where pd.rsid = '$rstid'
            ORDER BY ord.ordid DESC");
           
           
         
        
            if (mysqli_num_rows($query) > 0) {
              while ($row = mysqli_fetch_assoc($query)) {
                $status = $row['order_status'];
                $badgeClass = match($status) {
                  'Pending' => 'bg-warning',
                  'Confirmed' => 'bg-success',
                  'Cancelled' => 'bg-danger',
                  'Completed' => 'bg-secondary',
                  default => 'bg-light text-dark'
                };
                echo "<tr>
                        <td>#{$row['ordid']}</td>
                        <td>{$row['f_name']} {$row['l_name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['category']}</td>
                        <td>$" . number_format($row['total_amount'], 2) . "</td>
                        <td><span class='badge $badgeClass'>$status</span></td>
                        <td>" . date("d M Y", strtotime($row['ordcreated_at'])) . "</td>
                        <td>";

                if ($status == 'Pending') {
                    echo "<a href='restaurant orders.php?approve={$row['ordid']}' class='btn btn-sm btn-success me-1'>
                            <i class='fa fa-check'></i> Approve
                          </a>
                          <a href='restaurant orders.php?cancel={$row['ordid']}' class='btn btn-sm btn-danger'>
                            <i class='fa fa-times'></i> Cancel
                          </a>";
                } else {
                    echo "<button class='btn btn-sm btn-secondary' data-bs-toggle='modal' data-bs-target='#viewOrderModal{$row['ordid']}'>
                            <i class='fa fa-eye'></i> View
                          </button>";
                }

                echo "</td>
                      </tr>";

                // Order View Modal
                echo "
                <div class='modal fade' id='viewOrderModal{$row['ordid']}' tabindex='-1'>
                  <div class='modal-dialog modal-dialog-centered'>
                    <div class='modal-content'>
                      <div class='modal-header'>
                        <h5 class='modal-title'>Order #{$row['ordid']} Details</h5>
                        <button class='btn-close' data-bs-dismiss='modal'></button>
                      </div>
                      <div class='modal-body'>
                        <p><strong>Customer:</strong> {$row['f_name']} {$row['l_name']}</p>
                        <p><strong>Email:</strong> {$row['email']}</p>
                        <p><strong>Address:</strong> {$row['shipping_address']}</p>
                        <p><strong>Payment:</strong> {$row['payment_method']}</p>
                        <p><strong>Status:</strong> <span class='badge $badgeClass'>$status</span></p>
                        <p><strong>Amount:</strong> $" . number_format($row['total_amount'], 2) . "</p>
                        <p><strong>Order Date:</strong> " . date("d M Y, h:i A", strtotime($row['ordcreated_at'])) . "</p>
                      </div>
                      <div class='modal-footer'>
                        <button class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                      </div>
                    </div>
                  </div>
                </div>
                ";
              }
            } else {
              echo "<tr><td colspan='7' class='text-center text-muted'>No orders found</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
