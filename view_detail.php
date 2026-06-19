<?php
include 'userheader.php';
$rsid = $_GET['id']; 

$reviews_query = mysqli_query($conn, "SELECT * FROM reviews WHERE rsid='$rsid'");

// 2️⃣ Calculate average rating
$avg_query = mysqli_query($conn, "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE rsid='$rsid'");
$avg_data = mysqli_fetch_assoc($avg_query);
$average_rating = round($avg_data['avg_rating'], 1);
$total_reviews = $avg_data['total_reviews'];

// 3️⃣ Calculate rating distribution
$rating_counts = [];
for ($i = 1; $i <= 5; $i++) {
    $count_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM reviews WHERE rsid='$rsid' AND rating=$i");
    $row = mysqli_fetch_assoc($count_query);
    $rating_counts[$i] = $row['c'];
}


// Fetch average rating and total number of reviews for this restaurant
$reviewQuery1 = mysqli_query($conn, "
    SELECT 
        ROUND(AVG(rating), 1) AS avg_rating,
        COUNT(review_id) AS total_reviews
    FROM reviews
    WHERE rsid = '$rsid'
");

$reviewData1 = mysqli_fetch_assoc($reviewQuery1);

// Assign default values if no reviews found
$avg_rating1 = $reviewData1['avg_rating'] ? $reviewData1['avg_rating'] : 0;
$total_reviews1 = $reviewData1['total_reviews'] ? $reviewData1['total_reviews'] : 0;


if (isset($_POST['order'])) {
    $pid = $_POST['id'];
    $name = $_POST['name'];
    $quan = $_POST['quan'];
    $price = $_POST['price'];
    $total = $quan*$price;

    $insert = mysqli_query($conn, "insert into orderd(rsid, pid, uid, quantity, amount) values('$rsid', '$pid', '$uid', '$quan', '$total')");  
      if ($insert) {
        echo "<script>alert('Item Order successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Error Order item');</script>";
    }




}


?>

        <main class="main-content">
          
         
            
            

<?php 



$resul1 = mysqli_query($conn, "SELECT * FROM restaurant WHERE rsid = $rsid");
$row1 = mysqli_fetch_assoc($resul1);


?>
    
        <div class="container">
            <div class="breadcrumb slide-up">
                <a href="user dashboard.php">Home</a> / <a href="user dashboard.php">Restaurants</a> / <span><?php echo $row1['res_name']; ?></span>
            </div>
            <div class="restaurant-title slide-up delay-1">
    <h1><?php echo $row1['res_name']; ?></h1>

    <div class="rating-badge">
        <span><?php echo $avg_rating1; ?></span>
        <div class="stars">
            <?php
            $fullStars = floor($avg_rating1);
            $halfStar = ($avg_rating1 - $fullStars) >= 0.5;

            for ($i = 1; $i <= 5; $i++) {
                if ($i <= $fullStars) {
                    echo '<i class="fas fa-star"></i>'; // full star
                } elseif ($halfStar && $i == $fullStars + 1) {
                    echo '<i class="fas fa-star-half-alt"></i>'; // half star
                } else {
                    echo '<i class="far fa-star"></i>'; // empty star
                }
            }
            ?>
        </div>
        <span class="review-count">(<?php echo $total_reviews1; ?> reviews)</span>
    </div>

    <div class="tags">
        <span class="tag veg"><?php echo $row1['food']; ?></span>
    </div>
</div>

        </div>
    </section>

    <!-- Restaurant Gallery Section -->
    <section class="restaurant-gallery">
        <div class="container">
            <div class="gallery-main fade-in">
                <img src="image/<?php echo $row1['image']; ?> " alt="Salt n Pepper ">
            </div>
            <div class="gallery-thumbnails">
                <div class="thumbnail slide-up">
                    <img src="pasta.jpg" alt="Salt n Pepper">
                </div>
                <div class="thumbnail slide-up delay-1">
                    <img src="pizza.jpg" alt="Salt n Pepper">
                </div>
                <div class="thumbnail slide-up delay-2">
                    <img src="dessert.jpg" alt="Salt n Pepper">
                </div>
                <div class="thumbnail slide-up delay-3">
                    <img src="chiken.jpg" alt="Salt n Pepper">
                </div>
            </div>
        </div>
    </section>
    <!-- Add this section to your existing detail.html -->
<section class="ordering-section">
    <div class="container">
        <h2 class="section-title">Order Online</h2>
        
        <div class="dashboard-section">
        <a id="products-section"></a>
                <div class="menu-categories">
                <form action="#products-section" method="post">
<button type="submit" class="category-btn" name="all">All Items</button>
<button type="submit" class="category-btn" name="Appetizers">Appetizers</button>
<button type="submit" class="category-btn" name="main">Main Courses</button>
<button type="submit" class="category-btn" name="desserts">Desserts</button>
<button type="submit" class="category-btn" name="beverages">Beverages</button>
</form>
                </div>
                
                


<?php 
$whrSQL = "WHERE rsid=$rsid"; 

if(isset($_POST['Appetizers'])){ 
$whrSQL = "WHERE rsid='$rsid' and category='Appetizers'";
} 
elseif(isset($_POST['main'])){ 
$whrSQL = "WHERE rsid='$rsid' and  category='main'";
} 
elseif(isset($_POST['desserts'])){ 
$whrSQL = "WHERE rsid='$rsid' and  category='Desserts'";
} 
elseif(isset($_POST['beverages'])){ 
$whrSQL = "WHERE rsid='$rsid' and  category='Beverages'";
} 
// If 'All Items' or no button pressed, show all
else {
  $whrSQL = "WHERE rsid=$rsid"; 
}?>
        <div class="ordering-container">
            <div class="menu-items">
            
<div class="popular-dishes">
                        <h3>Popular Dishes</h3>
                        <div class="dishes-grid">
                        <?php 
$query = mysqli_query($conn, "SELECT * FROM product $whrSQL");
while($row = mysqli_fetch_assoc($query)){ 
?>
                            <div class="dish-card">
                                <img src="image/<?php echo $row['pimage']; ?>" alt="<?php echo $row['pname']; ?>">
                                <h4><?php echo $row['pname']; ?></h4>
                                <p class="price"><?php echo $row['price']; ?></p>
                                
                <!-- Edit Button -->

                <form action="cart.php" method="post">
          <input type="hidden" name="product_id" value="<?php echo $row['pid']; ?>">
          <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
          <button type="submit" 
                  name="add_to_cart" 
                  class="btn btn-warning btn-sm btn-edit">
            <i class="fas fa-shopping-cart text-lg"></i>
            <span>Add to Cart</span>
          </button>
        </form>

               
                            </div>
                            
                            <?php } ?>
                        </div>
                    </div>
                
                </div>
                
               
            
            
        </div>
    </div>
</section>

    <!-- Restaurant Details Section -->
    <section class="restaurant-details">
        <div class="container">
            <div class="details-grid">
                <div class="details-main slide-up">
                <h2>About <?php echo $row1['res_name'];?></h2>
                    <p><?php echo $row1['description'];?></p>
                    <div class="highlights">
                        <h3>Highlights</h3>
                        <ul>
                            <li><i class="fas fa-check"></i> Outdoor seating available</li>
                            <li><i class="fas fa-check"></i> Full bar with craft cocktails</li>
                            <li><i class="fas fa-check"></i> Private dining room</li>
                            <li><i class="fas fa-check"></i> Wheelchair accessible</li>
                            <li><i class="fas fa-check"></i> Free Wi-Fi</li>
                        </ul>
                    </div>
                    
                   
                
                <div class="details-sidebar slide-up delay-1">
                    <div class="sidebar-card">
                        <h3>Location & Hours</h3>
                        <div class="map-container-small" id="restaurant-map-small">
                            <!-- Small map will be loaded here -->
                            <div class="map-placeholder">
                                <i class="fas fa-map-marker-alt"></i>
                                <p>123 Pasta Street, Foodville</p>
                            </div>
                        </div>
                        <div class="contact-info">
                            <p><i class="fas fa-phone"></i> (+92)318-4900832</p>
                            <p><i class="fas fa-globe"></i> <a href="https://saltnpepper.com.pk/">www.salt n pepper.com</a></p>
                        </div>
                        <div class="opening-hours">
                            <h4>Opening Hours</h4>
                            <table>
                                <tr>
                                    <td>Monday - Thursday</td>
                                    <td>11:00 AM - 10:00 PM</td>
                                </tr>
                                <tr>
                                    <td>Friday - Saturday</td>
                                    <td>11:00 AM - 11:00 PM</td>
                                </tr>
                                <tr>
                                    <td>Sunday</td>
                                    <td>12:00 PM - 9:00 PM</td>
                                </tr>
                            </table>
                        </div>
                        <button class="btn-direction"><i class="fas fa-directions"></i> Get Directions</button>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="restaurant-reviews">
        <div class="container">
        <div class="reviews-header slide-up">
    <h2>Customer Reviews</h2>
    <a class="btn-write-review"  href="user_reviews.php?rsid=<?php echo $row1['rsid'];?>">Write a Review</a>
    
</div>

<div class="reviews-summary slide-up delay-1">
    <div class="summary-card">
        <div class="overall-rating">
            <span><?php echo $average_rating; ?></span>
            <div class="stars">
                <?php
                $fullStars = floor($average_rating);
                $halfStar = ($average_rating - $fullStars >= 0.5);

                for ($i = 1; $i <= $fullStars; $i++) echo '<i class="fas fa-star"></i>';
                if ($halfStar) echo '<i class="fas fa-star-half-alt"></i>';
                for ($i = $fullStars + $halfStar; $i < 5; $i++) echo '<i class="far fa-star"></i>';
                ?>
            </div>
            <p><?php echo $total_reviews; ?> reviews</p>
        </div>
    </div>

    <div class="rating-bars">
        <?php
        for ($i = 5; $i >= 1; $i--) {
            $percentage = ($total_reviews > 0) ? round(($rating_counts[$i] / $total_reviews) * 100) : 0;
            echo "
            <div class='rating-bar'>
                <span>$i <i class='fas fa-star'></i></span>
                <div class='bar-container'>
                    <div class='bar' style='width: {$percentage}%;'></div>
                </div>
                <span>{$percentage}%</span>
            </div>";
        }
        ?>
    </div>
</div>


<?php $rwquery = mysqli_query($conn, "select * from reviews as rw join user as us on rw.uid=us.uid where rsid='$rsid'");
while ($qrow = mysqli_fetch_assoc($rwquery)) {?>


            <div class="reviews-list">
                <div class="review-card slide-up">
                    <div class="review-header">
                        <div class="reviewer">
                            <div>
                                <h4><?php echo $qrow['f_name']. " ". $qrow['l_name'];?></h4>
                                <div class="rating-badge">
        <span><?php echo $qrow['rating']; ?></span>
        <div class="stars">
            <?php
            $fullStars = floor($qrow['rating']);
            $halfStar = ($qrow['rating'] - $fullStars) >= 0.5;

            for ($i = 1; $i <= 5; $i++) {
                if ($i <= $fullStars) {
                    echo '<i class="fas fa-star"></i>'; // full star
                } elseif ($halfStar && $i == $fullStars + 1) {
                    echo '<i class="fas fa-star-half-alt"></i>'; // half star
                } else {
                    echo '<i class="far fa-star"></i>'; // empty star
                }
            }
            ?>
        </div>
   
    </div>
                            </div>
                        </div>
                        <span class="review-date"><?php echo $qrow['commented_at'];?></span>
                    </div>
                    <div class="review-content">
                        <h3><?php echo $qrow['comment'];?></h3>
                    </div>
                  
                </div>
                <?php } ?>
              
        </div>
    </section>

    <!-- Similar Restaurants Section -->
    <section class="similar-restaurants">
        <div class="container">
            <h2 class="slide-up">Similar Restaurants</h2>
            <div class="restaurants-grid">
                <div class="restaurant-card slide-up">
                    <div class="card-image">
                        <img src="Tandoori.jpg" alt="Tandoori Restaurant Burewala">
                        <div class="rating">4.3 <i class="fas fa-star"></i></div>
                    </div>
                    <div class="card-content">
                        <h3>Tandoori Restaurant Burewala</h3>
                        <p class="cuisine">Chinese, Pakistani, and Continental dishes</p>
                        <p class="location"><i class="fas fa-map-marker-alt"></i> 0.7 miles away</p>
                        <div class="dietary">
                            <span class="veg">Vegetarian</span>
                        </div>
                    </div>
                </div>
                <div class="restaurant-card slide-up delay-1">
                    <div class="card-image">
                        <img src="nazarah.jpg" alt="Nazarah Cafe Burewala">
                        <div class="rating">4.1 <i class="fas fa-star"></i></div>
                    </div>
                    <div class="card-content">
                        <h3>Nazarah Cafe Burewala</h3>
                        <p class="cuisine">Chinese, Pakistani, and Continental dishes</p>
                        <p class="location"><i class="fas fa-map-marker-alt"></i> 1.1 miles away</p>
                        <div class="dietary">
                            <span class="veg">Vegetarian</span>
                            <span class="vgn">Chinese</span>
                        </div>
                    </div>
                </div>
                <div class="restaurant-card slide-up delay-2">
                    <div class="card-image">
                        <img src="royal.jpg" alt="The Royal Legacy">
                        <div class="rating">4.4 <i class="fas fa-star"></i></div>
                    </div>
                    <div class="card-content">
                        <h3>The Royal Legacy Burewala</h3>
                        <p class="cuisine">Chinese, Pakistani, and Continental dishes</p>
                        <p class="location"><i class="fas fa-map-marker-alt"></i> 1.3 miles away</p>
                        <div class="dietary">
                            <span class="gf">Gluten Free</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>EateryGuide</h3>
                    <p>Your trusted companion for discovering the best food places based on your preferences and location.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="Resturants.php">Restaurants</a></li>
                        <li><a href="About.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i>Pakistan</li>
                        <li><i class="fas fa-phone"></i> +92 3105426769</li>
                        <li><i class="fas fa-envelope"></i> info@eateryguide.com</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Eatery Guide. All rights reserved. Developed by M Mubashar, M Waseem, Aqdas</p>
            </div>
        </div>
    </footer>

    <!-- Review Modal -->
    <div class="modal" id="review-modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Write a Review</h2>
            <form class="review-form">
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="rating-input">
                        <i class="far fa-star" data-rating="1"></i>
                        <i class="far fa-star" data-rating="2"></i>
                        <i class="far fa-star" data-rating="3"></i>
                        <i class="far fa-star" data-rating="4"></i>
                        <i class="far fa-star" data-rating="5"></i>
                    </div>
                </div>
                <div class="form-group">
                    <label>Review Title</label>
                    <input type="text" placeholder="Summarize your experience">
                </div>
                <div class="form-group">
                    <label>Your Review</label>
                    <textarea placeholder="Share details of your experience..."></textarea>
                </div>
                <div class="form-group">
                    <label>Upload Photos (Optional)</label>
                    <div class="upload-photos">
                        <div class="upload-box">
                            <i class="fas fa-plus"></i>
                            <span>Add Photo</span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-submit-review">Submit Review</button>
            </form>
        </div>
    </div>

<!-- Edit Modal -->
<div class="modal fade" id="myModaledit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">Order Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <input type="hidden" name="id" id="itemId">

          <div class="mb-3">
            <label class="form-label">Item Name</label>
            <input type="text" class="form-control" name="name" id="itemName" readonly required>
          </div>

          <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" class="form-control" name="price" id="itemPrice" readonly min="0"  required>
          </div>
          <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" class="form-control" name="quan" id=""  min="0"  required>
               </div>
         
       
       </div>
        <div class="modal-footer ">
          <button type="submit" class="btn btn-primary" name="order">Place Order</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

    <script src="main.js"></script>
    <script src="maps.js"></script>

    <script>
document.addEventListener("DOMContentLoaded", function () {
  const editModal = document.getElementById("myModaledit");

  editModal.addEventListener("show.bs.modal", function (event) {
    const button = event.relatedTarget; // The button that triggered the modal

    // Get data from button
    const id = button.getAttribute("data-id");
    const name = button.getAttribute("data-name");
    const price = button.getAttribute("data-price");
 

    // Set modal fields
    document.getElementById("itemId").value = id;
    document.getElementById("itemName").value = name;
 
    document.getElementById("itemPrice").value = price;

});
});
</script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>