<?php
$conn = mysqli_connect('localhost', 'root', '', 'eatery_guide');
if(isset($_POST['signup'])){
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$pass = $_POST['password'];
$food = $_POST['food'];
$check = mysqli_query($conn, "select * from user where email='$email'");
if(mysqli_num_rows($check)>0){
    echo "<script> alert('Already Registered') </script>";
}
else{
$quer = mysqli_query($conn, "insert into user(f_name, l_name, email, password, food)
 values('$fname', '$lname', '$email', '$pass', '$food')");
 if($quer){
echo "<script> alert('Registered Sucessfully') </script>";
 }



}
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eatery Guide - Sign Up</title>
    <link rel="stylesheet" href="signup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <div class="logo">
                <i class="fas fa-utensils logo-icon"></i>
                <h1>Eatery Guide</h1>
            </div>
            <p class="tagline">Join our community of food enthusiasts</p>
            <div class="animated-bars">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <div class="testimonials">
                <div class="testimonial active">
                    <p>"Eatery Guide helped me discover amazing restaurants I never knew existed!"</p>
                    <div class="user">
                        <div class="avatar"><i class="fas fa-user"></i></div>
                        <div class="info">
                            <span class="name">CH Waseem</span>
                            <span class="title">Food Blogger</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial">
                    <p>"As a traveler, this app has been my go-to for finding authentic local cuisine."</p>
                    <div class="user">
                        <div class="avatar"><i class="fas fa-user"></i></div>
                        <div class="info">
                            <span class="name">Ali</span>
                            <span class="title">Travel Enthusiast</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial">
                    <p>"The personalized recommendations are spot on every time."</p>
                    <div class="user">
                        <div class="avatar"><i class="fas fa-user"></i></div>
                        <div class="info">
                            <span class="name">Raeesa</span>
                            <span class="title">Traveller</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="right-panel">
            <div class="signup-container">
                <h2>Create Your Account</h2>
                <p class="signup-subtitle">Join Eatery Guide to discover and share great dining experiences</p>
                <form id="signupForm" action="" method="post">
                
                    <div class="name-fields">
                        <div class="input-group floating">
                            <input type="text" id="firstName" name="fname" required>
                            <label for="firstName">First Name</label>
                            <i class="fas fa-user icon"></i>
                        </div>
                        <div class="input-group floating">
                            <input type="text" id="lastName" name="lname" required>
                            <label for="lastName">Last Name</label>
                        </div>
                    </div>
                    
                    <div class="input-group floating">
                        <input type="email" id="email" name="email" required>
                        <label for="email">Email</label>
                        <i class="fas fa-envelope icon"></i>
                    </div>
                    
                    <div class="input-group floating">
                        <input type="password" id="password" name="password" required pattern=".{8,}">
                        <label for="password">Password (min 8 characters)</label>
                        <i class="fas fa-lock icon"></i>
                        <i class="fas fa-eye-slash toggle-password" onclick="togglePassword('password')"></i>
                    </div>
                    
                   
                    
                    <div class="input-group">
                        <select id="foodPreference" name="food">
                            <option value="" disabled selected></option>
                            <option value="vegetarian">Vegetarian</option>
                            <option value="vegan">Vegan</option>
                            <option value="omnivore">Omnivore</option>
                            <option value="pescatarian">Pescatarian</option>
                            <option value="gluten-free">Gluten-Free</option>
                        </select>
                        <label for="foodPreference" class="select-label">Food Preference (Optional)</label>
                        <i class="fas fa-chevron-down select-icon"></i>
                    </div>
                    
                    <div class="terms">
                        <input type="checkbox" id="agreeTerms" required>
                        <label for="agreeTerms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
                    </div>
                    
                    <button type="submit" name="signup" class="signup-btn">
                        <span>Sign Up</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    
                    <div class="divider">
                        <span>or sign up with</span>
                    </div>
                    
                    <div class="social-signup">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i>
                            <span>Google</span>
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </button>
                    </div>
                    
                    <p class="login-link">Already have an account? <a href="login.php">Log in</a></p>
                </form>
            </div>
        </div>
    </div>
    
    <div class="floating-food">
        <div class="food-icon burger"><i class="fas fa-hamburger"></i></div>
        <div class="food-icon pizza"><i class="fas fa-pizza-slice"></i></div>
        <div class="food-icon ice-cream"><i class="fas fa-ice-cream"></i></div>
        <div class="food-icon coffee"><i class="fas fa-coffee"></i></div>
        <div class="food-icon sushi"><i class="fas fa-fish"></i></div>
        <div class="food-icon salad"><i class="fas fa-leaf"></i></div>
    </div>
    
    
</body>
</html>