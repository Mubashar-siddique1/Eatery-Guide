<?php  $conn = mysqli_connect('localhost', 'root', '', 'eatery_guide'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eatery Guide - Discover Best Food Places</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="animation.css">
    <link rel="stylesheet" href="about.css">
    <link rel="stylesheet" href="contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo-container">
                <img src="logoo1.png" alt="EateryGuide Logo" class="logo-img">
                <div class="logo-content">
                    <div class="logo-text">Eatery<span>Guide</span></div>
                    <div class="logo-slogan">Eat WEll Live Well</div>
                </div>
            </a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="About.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="Resturants.php">Restaurants</a>
                
                <a href="login.php" class="btn-login">Login</a>
                <a href="resturants register.php" class="btn-login">Register Restaurant</a>
            </div>
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- JavaScript to Highlight Active Link -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const currentPage = window.location.pathname.split("/").pop().toLowerCase();
        const links = document.querySelectorAll(".nav-links a");

        links.forEach(link => {
            const linkPage = link.getAttribute("href").split("/").pop().toLowerCase();
            if (linkPage === currentPage) {
                link.classList.add("active");
            } else {
                link.classList.remove("active");
            }
        });
    });
    </script>
</body>
</html>