<?php
session_start();
$fname = $_SESSION["fname"];
$lname = $_SESSION["lname"];
$uid = $_SESSION["uid"];
$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');


$rsid = $_GET['rsid'];

$ordid = '';
if(isset($_GET['appid'])){
$ordid = $_GET['appid'];
}

// Fetch order details (optional, to show product info)
$orderQuery = mysqli_query($conn, "SELECT * FROM orderd WHERE ordid='$ordid'");
$order = mysqli_fetch_assoc($orderQuery);

// Handle review submission
if (isset($_POST['submit_review'])) {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $user_id = $_SESSION["uid"];
   

    // Check if the user already submitted a review
    $check = mysqli_query($conn, "SELECT * FROM reviews WHERE ordid='$ordid' AND uid='$user_id' and rsid='$rsid'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('You already submitted a review for this order!');</script>";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO reviews (ordid, uid, rsid, rating, comment)
                                       VALUES ('$ordid', '$user_id', '$rsid', '$rating', '$comment')");
        if ($insert) {
            echo "<script>alert('Review submitted successfully!');</script>";
        } else {
            echo "<script>alert('Error submitting review.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Write a Review</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 40px; }
    .review-box { max-width: 600px; background: white; padding: 30px; margin: auto; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; margin-bottom: 20px; }
    textarea { width: 100%; height: 120px; margin-top: 10px; padding: 10px; border-radius: 6px; border: 1px solid #ccc; }
    button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
   
    button:hover { background: #218838; }
    .stars i { font-size: 24px; color: #ccc; cursor: pointer; }
    .stars i.active { color: #ff9800; }
  </style>
</head>
<body>
  <div class="review-box">
    <h2>Write a Review</h2>
    <form method="post">
      <label>Rating:</label>
      <div class="stars" id="stars">
        <input type="hidden" name="rating" id="rating" value="0">
        <i class="fa fa-star" data-value="1"></i>
        <i class="fa fa-star" data-value="2"></i>
        <i class="fa fa-star" data-value="3"></i>
        <i class="fa fa-star" data-value="4"></i>
        <i class="fa fa-star" data-value="5"></i>
      </div>

      <label>Comment:</label>
      <textarea name="comment" placeholder="Write your review here..." required></textarea><br><br>

      <button type="submit" name="submit_review">Submit Review</button>
       <a href="user dashboard.php" class="button"> Back</a>
    </form>
  </div>

  <script>
    const stars = document.querySelectorAll('.stars i');
    const ratingInput = document.getElementById('rating');

    stars.forEach((star, idx) => {
      star.addEventListener('click', () => {
        ratingInput.value = star.dataset.value;
        stars.forEach((s, i) => {
          s.classList.toggle('active', i < idx + 1);
        });
      });
    });
  </script>
</body>
</html>
