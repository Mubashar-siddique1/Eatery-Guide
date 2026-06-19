<?php
session_start();
$fname = $_SESSION["fname"];
$lname = $_SESSION["lname"];
$uid = $_SESSION["uid"];
$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Eatery Guide</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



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
                <h3><?php echo $fname." ".$lname;?></h3>
                </div>
            
            <nav class="dashboard-nav">
                <a href="user dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
                <a href="orders.php"><i class="fas fa-receipt"></i> Orders</a>
                <a href="user reviews.php"><i class="fas fa-star"></i> Reviews</a>
               
                <a href="#"><i class="fas fa-cog"></i> Settings</a>
            </nav>
            
            <div class="logout">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>
        