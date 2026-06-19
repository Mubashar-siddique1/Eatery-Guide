<?php

$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');
session_start();
$adminid = $_SESSION["adminid"];
$adminname = $_SESSION["adminname"];

$quey = mysqli_query($conn, "select * from restaurant where rsstatus='Pending'");
$count = mysqli_num_rows($quey);




if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $price = $_POST['price'];
    $cat = $_POST['cat'];
    $server_folder = "image/";
    $img = "";

 
    if (!empty($_FILES['Image']['name'])) {
        $img = basename($_FILES['Image']['name']);
        $Server_path = $server_folder . $img;

        // Try to upload image
        if (move_uploaded_file($_FILES["Image"]["tmp_name"], $Server_path)) {
    $update = mysqli_query($conn, "UPDATE product SET pname='$name', description='$desc', price='$price', category='$cat', pimage='$img' WHERE pid='$id'");  
      if ($update) {
        echo "<script>alert('Item updated successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error updating item');</script>";
    }

}
} else {
    $update1 = mysqli_query($conn, "
        UPDATE product 
        SET pname='$name', description='$desc', price='$price', category='$cat' 
        WHERE pid='$id'
    ");
    if ($update1) {
        echo "<script>alert('Item updated successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error updating item');</script>";
    }
}
}





if (isset($_POST['delete'])) {
    $id = $_POST['delete_id'];
    $delete = mysqli_query($conn, "DELETE FROM product WHERE pid='$id'");
    if ($delete) {
        echo "<script>alert('Item deleted successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error deleting item');</script>";
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin Dashboard - Eatery Guide</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="logo">
                <i class="fas fa-utensils"></i>
                <h2>EateryGuide</h2>
            </div>
            
            <div class="restaurant-info">
                <div class="avatar">R</div>
                <h3><?php echo $adminname; ?></h3>
            </div>
            
            <nav class="dashboard-nav">
                <a href="admin dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="request restaurant.php"><i class="fas fa-message"></i> Notification <span class="badge bg-danger"><?php echo $count;?> </span> </a>
                <a href="manage restaurant.php"><i class="fas fa-users"></i> Restaurant  </a>
                <a href="manage user.php"><i class="fas fa-users"></i> User </a>
                <a href="manage cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>           
                <a href="manage orders.php"><i class="fas fa-receipt"></i> Orders</a>
                <a href="admin reviews.php"><i class="fas fa-star"></i> Reviews</a>
            </nav>
            
            <div class="logout">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>
        