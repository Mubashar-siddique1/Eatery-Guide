<?php include 'header.php';?>

<?php

$searchKeyword = '' ;
$whrSQL = 'WHERE rsstatus="Approve"'; 
if(isset($_POST['searchSubmit'])){ 
  $searchKeyword = $_POST['keyword']; 
  if(!empty($searchKeyword)){
    // SQL query to filter records based on the search term
    $whrSQL = "WHERE rsstatus='Approve' and (res_name LIKE '%".$searchKeyword."%' OR address LIKE '%".$searchKeyword."%' OR food LIKE '%".$searchKeyword."%' )"; 
  }
}
// Get matched records from the database
$result = $conn->query("SELECT * FROM restaurant   $whrSQL ORDER BY rsid DESC"); 
// Highlight words in text
function highlightWords($text, $word){
  $text = preg_replace('#'. preg_quote($word) .'#i', '<span class="hlw">\\0</span>', $text); 
  return $text; 
}
?>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="slide-up">Discover the Best <span>Food Places</span> Near You</h1>
                <p class="slide-up delay-1">Find restaurants that match your taste, Budget, and Dietary preferences</p>
                <form method="post">
                <div class="search-box slide-up delay-2">
                    <input type="text" placeholder="Search by cuisine, location, or restaurant name"  name="keyword" value="<?php echo $searchKeyword;?>">
                    <button type="submit" name="searchSubmit"><i class="fas fa-search"></i></button>
                </div>
                </form>
                <div class="filters slide-up delay-3">
                    <span>Filter by:</span>
                    <select>
                        <option value="">Cuisine</option>
                        <option value="italian">Italian</option>
                        <option value="chinese">Chinese</option>
                        <option value="mexican">Mexican</option>
                    </select>
                    <select>
                        <option value="">Price Range</option>
                        <option value="1">500-1000</option>
                        <option value="2">1000-1500</option>
                        <option value="3">1500-2000</option>
                    </select>
                    <select>
                        <option value="">Dietary</option>
                        <option value="vegetarian">Vegetarian</option>
                        <option value="vegan">Vegan</option>
                        <option value="gluten-free">Gluten Free</option>
                    </select>
                </div>
            </div>
            <div class="hero-image fade-in delay-2">
                <img src="hero.jpg" alt="Delicious food">
            </div>
        </div>
    </section>

    <!-- Popular Restaurants Section -->
    <section class="popular-restaurants">
        <div class="container">
            <h2 class="section-title slide-up">Popular Near You</h2>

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
            <a href="Resturants.php" class="btn-view-all slide-up delay-3">View All Restaurants</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title slide-up">Why Choose Eatery Guide?</h2>
            <div class="features-grid">
                <div class="feature-card slide-up">
                    <div class="icon pulse">
                        <i class="fas fa-search-location"></i>
                    </div>
                    <h3>Smart Search</h3>
                    <p>Find exactly what you're craving with our advanced filters and location-based recommendations.</p>
                </div>
                <div class="feature-card slide-up delay-1">
                    <div class="icon pulse">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Reliable Reviews</h3>
                    <p>Read genuine reviews from real customers to make informed dining decisions.</p>
                </div>
                <div class="feature-card slide-up delay-2">
                    <div class="icon pulse">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Personalized</h3>
                    <p>Get recommendations tailored to your tastes and dietary preferences.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2 class="section-title slide-up">What Our Users Say</h2>
            <div class="testimonial-slider">
                <div class="testimonial active fade-in">
                    <div class="quote">"Eatery Guide helped me discover amazing vegan restaurants in my area that I never knew existed!"</div>
                    <div class="author">
                        <img src="mubashar(1).png.jpg" alt="Mubashar.">
                        <div>
                            <h4>Mubashar</h4>
                            <p>Foodie</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial fade-in">
                    <div class="quote">"The dietary filters saved me so much time when looking for gluten-free options for my family."</div>
                    <div class="author">
                        <img src="mubashar(2).jpg" alt="Waseem">
                        <div>
                            <h4>Waseem</h4>
                            <p>Family Man</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial fade-in">
                    <div class="quote">"As a Restaurant owner, Eatery Guide has brought us more customers who are genuinely interested in our cuisine."</div>
                    <div class="author">
                        <img src="images/user3.jpg" alt="Aqdas">
                        <div>
                            <h4>Aqdas</h4>
                            <p>Restaurant Owner</p>
                        </div>
                    </div>
                </div>
                <div class="slider-controls">
                    <button class="prev"><i class="fas fa-chevron-left"></i></button>
                    <div class="dots">
                        <span class="dot active"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                    <button class="next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content slide-up">
                <h2>Get Weekly Food Recommendations</h2>
                <p>Subscribe to our newsletter for the latest restaurant discoveries and exclusive deals.</p>
                <form>
                    <input type="email" placeholder="Your email address">
                    <button type="submit" class="btn-subscribe">Subscribe</button>
                </form>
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
                        <li><a href="privacy policy.php">Privacy Policy</a></li>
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
</body>
</html>