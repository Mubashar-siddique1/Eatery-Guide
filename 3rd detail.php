<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Italian Bistro - Eatery Guide</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <a href="main.html" class="logo-container">
                <!-- Logo Image -->
                <img src="logo2.png" alt="EateryGuide Logo" class="logo-img">
                <!-- Logo Text -->
                <div class="logo-text">Eatery<span>Guide</span></div>
            </a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="Resturants.php">Restaurants</a>
                <a href="About.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="login.php" class="btn-login">Login</a>
            </div>
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Restaurant Header Section -->
    <section class="restaurant-header">
        <div class="container">
            <div class="breadcrumb slide-up">
                <a href="index.php">Home</a> / <a href="Resturants.php">Restaurants</a> / <span>Shah Jahan Grill Multan</span>
            </div>
            <div class="restaurant-title slide-up delay-1">
                <h1>Shah Jahan Grill Multan</h1>
                <div class="rating-badge">
                    <span>4.5</span>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="review-count">(128 reviews)</span>
                </div>
                <div class="tags">
                    <span class="tag">Mix of Middle Eastern and Pakistani (desi) cuisine</span>
                    <span class="tag">$$</span>
                    <span class="tag veg">Vegetarian</span>
                    <span class="tag gf">Gluten Free</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Restaurant Gallery Section -->
    <section class="restaurant-gallery">
        <div class="container">
            <div class="gallery-main fade-in">
                <img src="inttrior shah.jpg" alt="Shah Jahan Grill ">
            </div>
            <div class="gallery-thumbnails">
                <div class="thumbnail slide-up">
                    <img src="sandwitchh.jpg" alt="Shah Jahan Grill">
                </div>
                <div class="thumbnail slide-up delay-1">
                    <img src="mutton masala.jpg" alt="Shah Jahan Grill">
                </div>
                <div class="thumbnail slide-up delay-2">
                    <img src="dessert.jpg" alt="Sonehri Restaurant">
                </div>
                <div class="thumbnail slide-up delay-3">
                    <img src="chiken.jpg" alt="Salt n Pepper">
                </div>
            </div>
        </div>
    </section>

    <!-- Restaurant Details Section -->
    <section class="restaurant-details">
        <div class="container">
            <div class="details-grid">
                <div class="details-main slide-up">
                    <h2>About Shah Jahan Grill Multan</h2>
                    <p>Authentic Imperial Cuisine. Our highly experienced Chefs use only the selected fresh ingredients, herbs and spices to prepare authentic Aromatic dishes..</p>
                    <p></p>
                    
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
                    
                    <div class="popular-dishes">
                        <h3>Popular Dishes</h3>
                        <div class="dishes-grid">
                            <div class="dish-card">
                                <img src="mutton masala.jpg" alt="Mutton Hari MIrch Masala">
                                <h4>Mutton Hari MIrch Masala</h4>
                                <p class="price">1999</p>
                            </div>
                            <div class="dish-card">
                                <img src="fish.jpg" alt="Fish and Chips">
                                <h4>Fish and Chips</h4>
                                <p class="price">2250</p>
                            </div>
                            <div class="dish-card">
                                <img src="chiken.jpg" alt="Chicken Handi">
                                <h4>Chicken Handi</h4>
                                <p class="price">2499</p>
                            </div>
                        </div>
                    </div>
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
                            <p><i class="fas fa-phone"></i>(061) 6220330</p>
                            <p><i class="fas fa-globe"></i> <a href="https://www.facebook.com/ShahjahanGrillOfficial/">www.shahjahn grill.com</a></p>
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
                    
                    

    <!-- Reviews Section -->
    <section class="restaurant-reviews">
        <div class="container">
            <div class="reviews-header slide-up">
                <h2>Customer Reviews</h2>
                <button class="btn-write-review">Write a Review</button>
            </div>
            
            <div class="reviews-summary slide-up delay-1">
                <div class="summary-card">
                    <div class="overall-rating">
                        <span>4.5</span>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p>128 reviews</p>
                    </div>
                </div>
                <div class="rating-bars">
                    <div class="rating-bar">
                        <span>5 <i class="fas fa-star"></i></span>
                        <div class="bar-container">
                            <div class="bar" style="width: 70%;"></div>
                        </div>
                        <span>70%</span>
                    </div>
                    <div class="rating-bar">
                        <span>4 <i class="fas fa-star"></i></span>
                        <div class="bar-container">
                            <div class="bar" style="width: 20%;"></div>
                        </div>
                        <span>20%</span>
                    </div>
                    <div class="rating-bar">
                        <span>3 <i class="fas fa-star"></i></span>
                        <div class="bar-container">
                            <div class="bar" style="width: 5%;"></div>
                        </div>
                        <span>5%</span>
                    </div>
                    <div class="rating-bar">
                        <span>2 <i class="fas fa-star"></i></span>
                        <div class="bar-container">
                            <div class="bar" style="width: 3%;"></div>
                        </div>
                        <span>3%</span>
                    </div>
                    <div class="rating-bar">
                        <span>1 <i class="fas fa-star"></i></span>
                        <div class="bar-container">
                            <div class="bar" style="width: 2%;"></div>
                        </div>
                        <span>2%</span>
                    </div>
                </div>
            </div>
            
            <div class="reviews-list">
                <div class="review-card slide-up">
                    <div class="review-header">
                        <div class="reviewer">
                            <img src="mubashar(2).jpg" alt="Waseem">
                            <div>
                                <h4>Waseem</h4>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <span class="review-date">2 weeks ago</span>
                    </div>
                    <div class="review-content">
                        <h3>Best in town!</h3>
                        <p>The Mutton Hari Mirch Masala was absolutely divine - perfectly al dente pasta with a rich, creamy sauce. The service was impeccable and the ambiance was cozy yet elegant. Will definitely be coming back!</p>
                    </div>
                    <div class="review-helpful">
                        <span>Was this review helpful?</span>
                        <button class="btn-helpful"><i class="fas fa-thumbs-up"></i> 12</button>
                        <button class="btn-helpful"><i class="fas fa-thumbs-down"></i> 1</button>
                    </div>
                </div>
                
                <div class="review-card slide-up delay-1">
                    <div class="review-header">
                        <div class="reviewer">
                            <img src="mubashar(1).png.jpg" alt="Sarah Miller">
                            <div>
                                <h4>Mubashar</h4>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <span class="review-date">1 month ago</span>
                    </div>
                    <div class="review-content">
                        <h3>Great food, slow service</h3>
                        <p>The food was excellent - the fish and chips had the perfect thin crust and fresh ingredients. However, the service was quite slow even though the restaurant wasn't full. Would still recommend for the food quality.</p>
                    </div>
                    <div class="review-helpful">
                        <span>Was this review helpful?</span>
                        <button class="btn-helpful"><i class="fas fa-thumbs-up"></i> 8</button>
                        <button class="btn-helpful"><i class="fas fa-thumbs-down"></i> 2</button>
                    </div>
                </div>
                
                <div class="review-card slide-up delay-2">
                    <div class="review-header">
                        <div class="reviewer">
                            <img src="images/reviewer3.jpg" alt="Michael Chen">
                            <div>
                                <h4>Aqdas</h4>
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <span class="review-date">2 months ago</span>
                    </div>
                    <div class="review-content">
                        <h3>Excellent gluten-free options</h3>
                        <p>As someone with celiac disease, I really appreciate their dedicated gluten-free menu. The gluten-free pasta was cooked perfectly and the staff was very knowledgeable about cross-contamination. The tiramisu was also amazing!</p>
                    </div>
                    <div class="review-helpful">
                        <span>Was this review helpful?</span>
                        <button class="btn-helpful"><i class="fas fa-thumbs-up"></i> 15</button>
                        <button class="btn-helpful"><i class="fas fa-thumbs-down"></i> 0</button>
                    </div>
                </div>
            </div>
            
            <div class="reviews-pagination slide-up delay-3">
                <button class="btn-load-more">Load More Reviews</button>
            </div>
        </div>
    </section>

    <!-- Similar Restaurants Section -->
    <section class="similar-restaurants">
        <div class="container">
            <h2 class="slide-up">Similar Restaurants</h2>
            <div class="restaurants-grid">
                <div class="restaurant-card slide-up">
                    <div class="card-image">
                        <img src="Ramada.jpeg" alt="Ramada Restaurant Multan">
                        <div class="rating">4.3 <i class="fas fa-star"></i></div>
                    </div>
                    <div class="card-content">
                        <h3>Ramada Restaurant Multan</h3>
                        <p class="cuisine"> Mix of Middle Eastern and Pakistani (desi) cuisine</p>
                        <p class="location"><i class="fas fa-map-marker-alt"></i> 0.7 miles away</p>
                        <div class="dietary">
                            <span class="veg">Italian</span>
                        </div>
                    </div>
                </div>
                <div class="restaurant-card slide-up delay-1">
                    <div class="card-image">
                        <img src="Bundu khan.jpeg" alt="Bundu Khan Resturant Multan">
                        <div class="rating">4.1 <i class="fas fa-star"></i></div>
                    </div>
                    <div class="card-content">
                        <h3>Bundu Khan Resturant Multan</h3>
                        <p class="cuisine">Mix of Middle Eastern and Pakistani (desi) cuisine</p>
                        <p class="location"><i class="fas fa-map-marker-alt"></i> 1.1 miles away</p>
                        <div class="dietary">
                            <span class="veg">Vegetarian</span>
                            <span class="vgn">italian</span>
                        </div>
                    </div>
                </div>
                <div class="restaurant-card slide-up delay-2">
                    <div class="card-image">
                        <img src="swarg.jpeg" alt="swarg Restaurant Multan">
                        <div class="rating">4.4 <i class="fas fa-star"></i></div>
                    </div>
                    <div class="card-content">
                        <h3>swarg Restaurant Multan</h3>
                        <p class="cuisine">Mix of Middle Eastern and Pakistani (desi) cuisine</p>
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

    <script src="main.js"></script>
    <script src="maps.js"></script>
</body>
</html>