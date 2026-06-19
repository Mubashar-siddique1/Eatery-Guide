
<?php

$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');
session_start();
$rstid = $_SESSION["rstid"];
$rsname = $_SESSION["rstname"];

$reviewQuery = mysqli_query($conn, "
    SELECT 
        ROUND(AVG(rating), 1) AS avg_rating,
        COUNT(review_id) AS total_reviews
    FROM reviews
    WHERE rsid = '$rstid'
");

$reviewData = mysqli_fetch_assoc($reviewQuery);

// Assign default values if no reviews found
$avg_rating = $reviewData['avg_rating'] ? $reviewData['avg_rating'] : 0;
$total_reviews = $reviewData['total_reviews'] ? $reviewData['total_reviews'] : 0;


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Dashboard - Eatery Guide</title>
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
                <h3><?php echo $rsname; ?></h3>
                <p><?php echo $avg_rating;?> <i class="fas fa-star"></i> (<?php echo $total_reviews;?> reviews)</p>
            </div>
            
            <nav class="dashboard-nav">
                <a href="restaurant dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="restaurant cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
                <a href="restaurant orders.php"><i class="fas fa-receipt"></i> Orders</a>
                <a href="restaurant reviews.php"><i class="fas fa-star"></i> Reviews</a>
            </nav>
            
            <div class="logout">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>
        
   