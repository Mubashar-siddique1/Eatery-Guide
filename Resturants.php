<?php include 'header.php';?>

<?php

$searchKeyword = '';
 $whrSQL = 'WHERE rsstatus="Approve"'; ; 
if(isset($_POST['searchSubmit'])){ 
  $searchKeyword = $_POST['keyword']; 
  if(!empty($searchKeyword)){
    // SQL query to filter records based on the search term
    $whrSQL = "WHERE rsstatus='Approve' and (res_name LIKE '%".$searchKeyword."%' OR address LIKE '%".$searchKeyword."%' OR food LIKE '%".$searchKeyword."%' )"; 
  }
}
// Get matched records from the database
$result = $conn->query("SELECT * FROM restaurant   $whrSQL ORDER BY rsid DESC"); 
$count = mysqli_num_rows($result);
// Highlight words in text
function highlightWords($text, $word){
  $text = preg_replace('#'. preg_quote($word) .'#i', '<span class="hlw">\\0</span>', $text); 
  return $text; 
}
?>
    <!-- Restaurant Search Section -->
    <section class="restaurant-search">
        <div class="container">
            <h1 class="slide-up">Find Your Perfect Dining Spot</h1>
            <div class="search-container slide-up delay-1">
            <form method="post">
                <div class="search-box">
                    <input type="text" placeholder="Search by name, cuisine, or location"  name="keyword" value="<?php echo $searchKeyword;?>">
                    <button type="submit" name="searchSubmit"><i class="fas fa-search"></i></button>
                </div>
               </form>
                <div class="advanced-filters">
                    <button class="btn-filter-toggle">Advanced Filters <i class="fas fa-sliders-h"></i></button>
                    <div class="filter-options">
                        <div class="filter-group">
                            <label>Cuisine</label>
                            <div class="filter-tags">
                                <span class="tag">Italian</span>
                                <span class="tag">Chinese</span>
                                <span class="tag">Indian</span>
                                <span class="tag">Mexican</span>
                                <span class="tag">American</span>
                            </div>
                        </div>
                        <div class="filter-group">
                            <label>Price Range</label>
                            <div class="price-ranges">
                                <span class="price-range">$</span>
                                <span class="price-range">$$</span>
                                <span class="price-range">$$$</span>
                                <span class="price-range">$$$$</span>
                            </div>
                        </div>
                        <div class="filter-group">
                            <label>Dietary</label>
                            <div class="dietary-options">
                                <span class="dietary-option"><i class="fas fa-leaf"></i> Vegetarian</span>
                                <span class="dietary-option"><i class="fas fa-seedling"></i> Vegan</span>
                                <span class="dietary-option"><i class="fas fa-bread-slice"></i> Gluten Free</span>
                            </div>
                        </div>
                        <div class="filter-group">
                            <label>Rating</label>
                            <div class="rating-filter">
                                <span class="star-filter"><i class="fas fa-star"></i> 4+</span>
                                <span class="star-filter"><i class="fas fa-star"></i> 3+</span>
                                <span class="star-filter"><i class="fas fa-star"></i> 2+</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Restaurant Listing Section -->
    <section class="restaurant-listing">
        <div class="container">
            <div class="listing-header slide-up">
                <h2><?php echo $count;?> Restaurants Found</h2>
                <div class="sort-options">
                    <span>Sort by:</span>
                    <select>
                        <option value="rating">Rating</option>
                        <option value="distance">Distance</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                    </select>
                </div>
            </div>
            <div class="restaurants-grid">
                <!-- Restaurant cards will be populated here -->
                <?php
      if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            ?>

                <div class="restaurant-card-large slide-up">
                    <div class="card-image">
                    <img src="image/<?php echo $row['image'];?>" alt="Salt’n Pepper">
                        <div class="rating"><?php
                        $rstid = $row['rsid'];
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
echo $avg_rating;
?> <i class="fas fa-star"></i></div>
                        <div class="distance">1.2 miles</div>
                    </div>
                  
                    <div class="card-content">
                        <h3><?php echo $row['res_name'];?></h3>
                        <p class="cuisine"></p>
                        <p class="description"><?php echo $row['description'];?></p>
                        <p class="location"><i class="fas fa-map-marker-alt"></i> <?php echo $row['address'];?></p>
                      
                        <div class="dietary">
                            <span class="veg"><?php echo $row['food'];?></span>
                        </div>
                        <div class="card-footer">
                            <a href="details.php?id=<?php echo $row['rsid'];?>" class="btn-view">View Details</a>
                            <div class="actions">
                                <button class="btn-favorite"><i class="far fa-heart"></i> Save</button>
                                <button class="btn-direction"><i class="fas fa-directions"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } } ?>
             
                
               
                
                <!-- More restaurant cards would go here -->
            </div>
            <div class="pagination slide-up delay-3">
                <button class="btn-pagination active">1</button>
                <button class="btn-pagination">2</button>
                <button class="btn-pagination">3</button>
                <button class="btn-pagination">4</button>
                <button class="btn-pagination">Next <i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Map View Section -->
    <section class="map-view">
        <div class="container">
            <h2 class="slide-up">Restaurants on Map</h2>
            <div class="map-container fade-in" id="restaurant-map">
                <!-- Google Map will be loaded here -->
                <div class="map-placeholder">
                    <i class="fas fa-map-marked-alt"></i>
                    <p>Interactive map showing restaurant locations</p>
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
                        <li><a href="Resturant.php">Restaurants</a></li>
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
                        <li><i class="fas fa-map-marker-alt"></i> Pakistan</li>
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

    <script src="main.js"></script>
    <script src="maps.js"></script>
</body>
</html>