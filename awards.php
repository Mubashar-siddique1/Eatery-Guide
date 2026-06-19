<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Awards - Eatery Guide</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
     <!-- Navigation Bar -->
     <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo-container">
                <!-- Logo Image -->
                <img src="logo2.png" alt="EateryGuide Logo" class="logo-img">
                <!-- Logo Text -->
                <div class="logo-text">Eatery<span>Guide</span></div>
            </a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="Resturants.php">Restaurants</a>
                <a href="awards.php" class="active">Awards</a>
                <a href="About.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="login.php" class="btn-login">Login</a>
            </div>
        </div>
    </nav>

    <section class="awards-hero">
        <div class="container">
            <h1>Eatery Guide Awards</h1>
            <p>Celebrating excellence in dining experiences</p>
        </div>
    </section>

    <section class="awards-container">
        <div class="container">
            <div class="awards-tabs">
                <button class="tab-btn active" data-year="2025">2025</button>
                <button class="tab-btn" data-year="2025">2025</button>
                <button class="tab-btn" data-year="2025">2025</button>
            </div>
            
            <div class="awards-content">
                <div class="award-category">
                    <h2><i class="fas fa-trophy"></i> Restaurant of the Year</h2>
                    <div class="winner-card">
                        <img src="slt1.jpeg" alt="Salt n Pepper">
                        <div class="winner-details">
                            <h3>Salt n Pepper</h3>
                            <div class="rating">4.8 <i class="fas fa-star"></i></div>
                            <p>"Consistently delivering exceptional food and service, Salt n Pepper has earned our highest honor this year."</p>
                            <a href="detail.html" class="btn-view">View Restaurant</a>
                        </div>
                    </div>
                </div>
                
                <div class="award-category">
                    <h2><i class="fas fa-utensils"></i> Best New Restaurant</h2>
                    <div class="winner-card">
                        <img src="sonehri.jpg" alt="Sonehri Resturant Sahiwal">
                        <div class="winner-details">
                            <h3>Sonehri Resturant Sahiwal</h3>
                            <div class="rating">4.6 <i class="fas fa-star"></i></div>
                            <p>"A fresh take on traditional flavors that has quickly become a local favorite."</p>
                            <a href="2nd detail.html" class="btn-view">View Restaurant</a>
                        </div>
                    </div>
                </div>
                
                <div class="award-category">
                    <h2><i class="fas fa-leaf"></i> Best Vegetarian Options</h2>
                    <div class="winner-card">
                        <img src="shahjahan .jpg" alt="Shah Jahan Grill Multan">
                        <div class="winner-details">
                            <h3>Shah Jahan Grill Multan</h3>
                            <div class="rating">4.7 <i class="fas fa-star"></i></div>
                            <p>"Innovative vegetarian dishes that satisfy even the most discerning palates."</p>
                            <a href="3rd detail.html" class="btn-view">View Restaurant</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="awards.js"></script>
</body>
</html>